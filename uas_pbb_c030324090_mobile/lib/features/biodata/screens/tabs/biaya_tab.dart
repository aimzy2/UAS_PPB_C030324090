import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../../core/theme/app_theme.dart';
import '../../../../shared/widgets/form_widgets.dart';
import '../../providers/biodata_provider.dart';

class BiayaTab extends ConsumerStatefulWidget {
  const BiayaTab({super.key});

  @override
  ConsumerState<BiayaTab> createState() => _BiayaTabState();
}

class _BiayaTabState extends ConsumerState<BiayaTab>
    with AutomaticKeepAliveClientMixin {
  final _formKey = GlobalKey<FormState>();
  final _estimasiBiayaCtrl = TextEditingController();
  String? _rencanaTinggal;
  bool _isVerified = false;

  @override
  bool get wantKeepAlive => true;

  @override
  void dispose() {
    _estimasiBiayaCtrl.dispose();
    super.dispose();
  }

  void _populate(Map<String, dynamic> data) {
    _rencanaTinggal = data['rencana_tinggal'];
    final biaya = data['estimasi_biaya'];
    if (biaya != null) {
      _estimasiBiayaCtrl.text = biaya.toString().replaceAll('.00', '');
    }
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;
    final data = {
      if (_rencanaTinggal != null) 'rencana_tinggal': _rencanaTinggal,
      if (_estimasiBiayaCtrl.text.isNotEmpty) 'estimasi_biaya': num.tryParse(_estimasiBiayaCtrl.text),
    };
    final ok = await ref.read(saveTabProvider('biaya').notifier).save(data);
    if (ok && mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Data biaya berhasil disimpan!'), backgroundColor: AppColors.success),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    final tabData = ref.watch(tabDataProvider('biaya'));
    final saveState = ref.watch(saveTabProvider('biaya'));

    ref.watch(biodataSummaryProvider).whenData((s) {
      _isVerified = s['status_verifikasi'] == 'diverifikasi';
    });

    ref.listen(saveTabProvider('biaya'), (_, state) {
      if (state.error != null) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(state.error!), backgroundColor: AppColors.error),
        );
      }
    });

    return tabData.when(
      loading: () => const SkeletonLoader(fieldCount: 2),
      error: (err, _) => ErrorRetry(message: err.toString(), onRetry: () => ref.invalidate(tabDataProvider('biaya'))),
      data: (data) {
        if (data != null && _estimasiBiayaCtrl.text.isEmpty && _rencanaTinggal == null) {
          _populate(data);
        }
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
                    PmbDropdown(
                      label: 'Rencana Tinggal',
                      value: _rencanaTinggal,
                      prefixIcon: Icons.house_outlined,
                      enabled: enabled,
                      items: const [
                        DropdownMenuItem(value: 'kos', child: Text('Kos')),
                        DropdownMenuItem(value: 'kontrak', child: Text('Kontrak')),
                        DropdownMenuItem(value: 'rumah_ortu', child: Text('Rumah Orang Tua')),
                        DropdownMenuItem(value: 'asrama', child: Text('Asrama')),
                      ],
                      onChanged: (v) => setState(() => _rencanaTinggal = v),
                    ),
                    PmbTextField(
                      controller: _estimasiBiayaCtrl,
                      label: 'Estimasi Biaya Hidup/Bulan (Rp)',
                      hint: 'Contoh: 1500000',
                      prefixIcon: Icons.payments_outlined,
                      keyboardType: TextInputType.number,
                      enabled: enabled,
                      inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                    ),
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
