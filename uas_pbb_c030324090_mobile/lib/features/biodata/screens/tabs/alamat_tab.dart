import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../../core/theme/app_theme.dart';
import '../../../../shared/widgets/form_widgets.dart';
import '../../providers/biodata_provider.dart';

class AlamatTab extends ConsumerStatefulWidget {
  const AlamatTab({super.key});

  @override
  ConsumerState<AlamatTab> createState() => _AlamatTabState();
}

class _AlamatTabState extends ConsumerState<AlamatTab>
    with AutomaticKeepAliveClientMixin {
  final _formKey = GlobalKey<FormState>();
  final _alamatCtrl = TextEditingController();
  final _rtRwCtrl = TextEditingController();
  final _kecCtrl = TextEditingController();
  final _kabKotaCtrl = TextEditingController();
  final _provCtrl = TextEditingController();
  final _kodePosCtrl = TextEditingController();
  bool _isVerified = false;

  @override
  bool get wantKeepAlive => true;

  @override
  void dispose() {
    _alamatCtrl.dispose();
    _rtRwCtrl.dispose();
    _kecCtrl.dispose();
    _kabKotaCtrl.dispose();
    _provCtrl.dispose();
    _kodePosCtrl.dispose();
    super.dispose();
  }

  void _populate(Map<String, dynamic> data) {
    _alamatCtrl.text = data['alamat_lengkap'] ?? '';
    _rtRwCtrl.text = data['rt_rw'] ?? '';
    _kecCtrl.text = data['kecamatan'] ?? '';
    _kabKotaCtrl.text = data['kabupaten_kota'] ?? '';
    _provCtrl.text = data['provinsi'] ?? '';
    _kodePosCtrl.text = data['kode_pos'] ?? '';
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;
    final data = {
      'alamat_lengkap': _alamatCtrl.text,
      'rt_rw': _rtRwCtrl.text,
      'kecamatan': _kecCtrl.text,
      'kabupaten_kota': _kabKotaCtrl.text,
      'provinsi': _provCtrl.text,
      'kode_pos': _kodePosCtrl.text,
    };
    final ok = await ref.read(saveTabProvider('alamat').notifier).save(data);
    if (ok && mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Data alamat berhasil disimpan!'), backgroundColor: AppColors.success),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    final tabData = ref.watch(tabDataProvider('alamat'));
    final saveState = ref.watch(saveTabProvider('alamat'));

    // Check verified status from summary
    ref.watch(biodataSummaryProvider).whenData((s) {
      _isVerified = s['status_verifikasi'] == 'diverifikasi';
    });

    ref.listen(saveTabProvider('alamat'), (_, state) {
      if (state.error != null) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(state.error!), backgroundColor: AppColors.error),
        );
      }
    });

    return tabData.when(
      loading: () => const SkeletonLoader(fieldCount: 6),
      error: (err, _) => ErrorRetry(message: err.toString(), onRetry: () => ref.invalidate(tabDataProvider('alamat'))),
      data: (data) {
        if (data != null && _alamatCtrl.text.isEmpty) _populate(data);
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
                    PmbTextField(controller: _alamatCtrl, label: 'Alamat Lengkap *', prefixIcon: Icons.home_outlined, maxLines: 2, enabled: enabled, validator: (v) => (v == null || v.trim().isEmpty) ? 'Alamat wajib diisi' : null),
                    PmbTextField(controller: _rtRwCtrl, label: 'RT/RW', hint: '001/002', prefixIcon: Icons.grid_view_outlined, enabled: enabled),
                    PmbTextField(controller: _kecCtrl, label: 'Kecamatan', prefixIcon: Icons.location_on_outlined, enabled: enabled),
                    PmbTextField(controller: _kabKotaCtrl, label: 'Kabupaten/Kota', prefixIcon: Icons.location_city_outlined, enabled: enabled),
                    PmbTextField(controller: _provCtrl, label: 'Provinsi', prefixIcon: Icons.map_outlined, enabled: enabled),
                    PmbTextField(controller: _kodePosCtrl, label: 'Kode Pos', hint: '12345', prefixIcon: Icons.local_post_office_outlined, keyboardType: TextInputType.number, maxLength: 5, enabled: enabled, inputFormatters: [FilteringTextInputFormatter.digitsOnly], validator: (v) { if (v != null && v.isNotEmpty && v.length != 5) return 'Kode pos harus 5 digit'; return null; }),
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
