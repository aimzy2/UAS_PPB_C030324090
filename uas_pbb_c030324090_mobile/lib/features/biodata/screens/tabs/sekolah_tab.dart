import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../../core/theme/app_theme.dart';
import '../../../../shared/widgets/form_widgets.dart';
import '../../providers/biodata_provider.dart';

class SekolahTab extends ConsumerStatefulWidget {
  const SekolahTab({super.key});

  @override
  ConsumerState<SekolahTab> createState() => _SekolahTabState();
}

class _SekolahTabState extends ConsumerState<SekolahTab>
    with AutomaticKeepAliveClientMixin {
  final _formKey = GlobalKey<FormState>();
  final _asalSekolahCtrl = TextEditingController();
  final _jurusanCtrl = TextEditingController();
  final _tahunLulusCtrl = TextEditingController();
  final _nilaiCtrl = TextEditingController();
  bool _isVerified = false;

  @override
  bool get wantKeepAlive => true;

  @override
  void dispose() {
    _asalSekolahCtrl.dispose();
    _jurusanCtrl.dispose();
    _tahunLulusCtrl.dispose();
    _nilaiCtrl.dispose();
    super.dispose();
  }

  void _populate(Map<String, dynamic> data) {
    _asalSekolahCtrl.text = data['asal_sekolah'] ?? '';
    _jurusanCtrl.text = data['jurusan'] ?? '';
    _tahunLulusCtrl.text = (data['tahun_lulus'] ?? '').toString();
    if (_tahunLulusCtrl.text == 'null') _tahunLulusCtrl.text = '';
    final nilai = data['nilai_rata_rata'];
    if (nilai != null) _nilaiCtrl.text = nilai.toString();
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;
    final data = {
      'asal_sekolah': _asalSekolahCtrl.text,
      'jurusan': _jurusanCtrl.text,
      if (_tahunLulusCtrl.text.isNotEmpty) 'tahun_lulus': int.tryParse(_tahunLulusCtrl.text),
      if (_nilaiCtrl.text.isNotEmpty) 'nilai_rata_rata': num.tryParse(_nilaiCtrl.text),
    };
    final ok = await ref.read(saveTabProvider('sekolah').notifier).save(data);
    if (ok && mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Data sekolah berhasil disimpan!'), backgroundColor: AppColors.success),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    final tabData = ref.watch(tabDataProvider('sekolah'));
    final saveState = ref.watch(saveTabProvider('sekolah'));

    ref.watch(biodataSummaryProvider).whenData((s) {
      _isVerified = s['status_verifikasi'] == 'diverifikasi';
    });

    ref.listen(saveTabProvider('sekolah'), (_, state) {
      if (state.error != null) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(state.error!), backgroundColor: AppColors.error),
        );
      }
    });

    return tabData.when(
      loading: () => const SkeletonLoader(fieldCount: 4),
      error: (err, _) => ErrorRetry(message: err.toString(), onRetry: () => ref.invalidate(tabDataProvider('sekolah'))),
      data: (data) {
        if (data != null && _asalSekolahCtrl.text.isEmpty) _populate(data);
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
                    PmbTextField(controller: _asalSekolahCtrl, label: 'Asal Sekolah *', prefixIcon: Icons.school_outlined, enabled: enabled, validator: (v) => (v == null || v.trim().isEmpty) ? 'Wajib diisi' : null),
                    PmbTextField(controller: _jurusanCtrl, label: 'Jurusan *', prefixIcon: Icons.category_outlined, enabled: enabled, validator: (v) => (v == null || v.trim().isEmpty) ? 'Wajib diisi' : null),
                    PmbTextField(
                      controller: _tahunLulusCtrl,
                      label: 'Tahun Lulus',
                      hint: '2026',
                      prefixIcon: Icons.calendar_month_outlined,
                      keyboardType: TextInputType.number,
                      maxLength: 4,
                      enabled: enabled,
                      inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                      validator: (v) {
                        if (v != null && v.isNotEmpty) {
                          final y = int.tryParse(v);
                          if (y == null || y < 2000 || y > 2030) return 'Tahun tidak valid';
                        }
                        return null;
                      },
                    ),
                    PmbTextField(
                      controller: _nilaiCtrl,
                      label: 'Nilai Rata-rata (0-100)',
                      hint: '85.50',
                      prefixIcon: Icons.grade_outlined,
                      keyboardType: const TextInputType.numberWithOptions(decimal: true),
                      enabled: enabled,
                      validator: (v) {
                        if (v != null && v.isNotEmpty) {
                          final n = num.tryParse(v);
                          if (n == null || n < 0 || n > 100) return 'Nilai harus 0-100';
                        }
                        return null;
                      },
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
