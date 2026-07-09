import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../../core/theme/app_theme.dart';
import '../../../../shared/widgets/form_widgets.dart';
import '../../providers/biodata_provider.dart';

class OrtuTab extends ConsumerStatefulWidget {
  const OrtuTab({super.key});

  @override
  ConsumerState<OrtuTab> createState() => _OrtuTabState();
}

class _OrtuTabState extends ConsumerState<OrtuTab>
    with AutomaticKeepAliveClientMixin {
  final _formKey = GlobalKey<FormState>();
  final _namaAyahCtrl = TextEditingController();
  final _namaIbuCtrl = TextEditingController();
  final _pekerjaanAyahCtrl = TextEditingController();
  final _pekerjaanIbuCtrl = TextEditingController();
  final _penghasilanCtrl = TextEditingController();
  final _noHpWaliCtrl = TextEditingController();
  bool _isVerified = false;

  @override
  bool get wantKeepAlive => true;

  @override
  void dispose() {
    _namaAyahCtrl.dispose();
    _namaIbuCtrl.dispose();
    _pekerjaanAyahCtrl.dispose();
    _pekerjaanIbuCtrl.dispose();
    _penghasilanCtrl.dispose();
    _noHpWaliCtrl.dispose();
    super.dispose();
  }

  void _populate(Map<String, dynamic> data) {
    _namaAyahCtrl.text = data['nama_ayah'] ?? '';
    _namaIbuCtrl.text = data['nama_ibu'] ?? '';
    _pekerjaanAyahCtrl.text = data['pekerjaan_ayah'] ?? '';
    _pekerjaanIbuCtrl.text = data['pekerjaan_ibu'] ?? '';
    final penghasilan = data['penghasilan'];
    if (penghasilan != null) {
      _penghasilanCtrl.text = penghasilan.toString().replaceAll('.00', '');
    }
    _noHpWaliCtrl.text = data['no_hp_wali'] ?? '';
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;
    final data = {
      'nama_ayah': _namaAyahCtrl.text,
      'nama_ibu': _namaIbuCtrl.text,
      'pekerjaan_ayah': _pekerjaanAyahCtrl.text,
      'pekerjaan_ibu': _pekerjaanIbuCtrl.text,
      if (_penghasilanCtrl.text.isNotEmpty) 'penghasilan': num.tryParse(_penghasilanCtrl.text),
      if (_noHpWaliCtrl.text.isNotEmpty) 'no_hp_wali': _noHpWaliCtrl.text,
    };
    final ok = await ref.read(saveTabProvider('ortu').notifier).save(data);
    if (ok && mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Data orang tua berhasil disimpan!'), backgroundColor: AppColors.success),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    final tabData = ref.watch(tabDataProvider('ortu'));
    final saveState = ref.watch(saveTabProvider('ortu'));

    ref.watch(biodataSummaryProvider).whenData((s) {
      _isVerified = s['status_verifikasi'] == 'diverifikasi';
    });

    ref.listen(saveTabProvider('ortu'), (_, state) {
      if (state.error != null) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(state.error!), backgroundColor: AppColors.error),
        );
      }
    });

    return tabData.when(
      loading: () => const SkeletonLoader(fieldCount: 6),
      error: (err, _) => ErrorRetry(message: err.toString(), onRetry: () => ref.invalidate(tabDataProvider('ortu'))),
      data: (data) {
        if (data != null && _namaAyahCtrl.text.isEmpty) _populate(data);
        final enabled = !_isVerified;

        return SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              if (_isVerified) _verifiedBanner(),
              Form(
                key: _formKey,
                child: Column(
                  children: [
                    PmbTextField(controller: _namaAyahCtrl, label: 'Nama Ayah *', prefixIcon: Icons.person_outline, enabled: enabled, validator: (v) => (v == null || v.trim().isEmpty) ? 'Wajib diisi' : null),
                    PmbTextField(controller: _namaIbuCtrl, label: 'Nama Ibu *', prefixIcon: Icons.person_outline, enabled: enabled, validator: (v) => (v == null || v.trim().isEmpty) ? 'Wajib diisi' : null),
                    PmbTextField(controller: _pekerjaanAyahCtrl, label: 'Pekerjaan Ayah', prefixIcon: Icons.work_outline, enabled: enabled),
                    PmbTextField(controller: _pekerjaanIbuCtrl, label: 'Pekerjaan Ibu', prefixIcon: Icons.work_outline, enabled: enabled),
                    PmbTextField(controller: _penghasilanCtrl, label: 'Penghasilan (Rp)', hint: 'Contoh: 5000000', prefixIcon: Icons.payments_outlined, keyboardType: TextInputType.number, enabled: enabled, inputFormatters: [FilteringTextInputFormatter.digitsOnly]),
                    PmbTextField(controller: _noHpWaliCtrl, label: 'No. HP Wali', hint: '08xxxxxxxxxx', prefixIcon: Icons.phone_outlined, keyboardType: TextInputType.phone, enabled: enabled, inputFormatters: [FilteringTextInputFormatter.digitsOnly], validator: (v) { if (v != null && v.isNotEmpty && !RegExp(r'^08[0-9]{8,11}$').hasMatch(v)) return 'Format: 08xxxxxxxxxx'; return null; }),
                    if (enabled) PmbSaveButton(isLoading: saveState.isLoading, onPressed: _save),
                  ],
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Widget _verifiedBanner() => Container(
    margin: const EdgeInsets.only(bottom: 16), padding: const EdgeInsets.all(14),
    decoration: BoxDecoration(color: AppColors.statusVerifiedBg, borderRadius: BorderRadius.circular(12), border: Border.all(color: AppColors.statusVerified.withValues(alpha: 0.3))),
    child: const Row(children: [Icon(Icons.verified_rounded, color: AppColors.statusVerified, size: 22), SizedBox(width: 10), Expanded(child: Text('Data Anda sudah diverifikasi.', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w500, color: AppColors.statusVerified)))]),
  );
}
