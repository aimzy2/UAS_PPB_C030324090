import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../../core/theme/app_theme.dart';
import '../../../../shared/widgets/form_widgets.dart';
import '../../providers/biodata_provider.dart';

class ProfileTab extends ConsumerStatefulWidget {
  const ProfileTab({super.key});

  @override
  ConsumerState<ProfileTab> createState() => _ProfileTabState();
}

class _ProfileTabState extends ConsumerState<ProfileTab>
    with AutomaticKeepAliveClientMixin {
  final _formKey = GlobalKey<FormState>();
  final _nisnCtrl = TextEditingController();
  final _nikCtrl = TextEditingController();
  final _namaCtrl = TextEditingController();
  final _npwpCtrl = TextEditingController();
  final _tempatLahirCtrl = TextEditingController();
  final _tglLahirCtrl = TextEditingController();
  final _noHpCtrl = TextEditingController();
  String? _agama;
  String? _jenisKelamin;
  String? _golDarah;
  DateTime? _selectedDate;
  bool _isVerified = false;

  @override
  bool get wantKeepAlive => true;

  @override
  void dispose() {
    _nisnCtrl.dispose();
    _nikCtrl.dispose();
    _namaCtrl.dispose();
    _npwpCtrl.dispose();
    _tempatLahirCtrl.dispose();
    _tglLahirCtrl.dispose();
    _noHpCtrl.dispose();
    super.dispose();
  }

  void _populateFields(Map<String, dynamic> data) {
    _nisnCtrl.text = data['nisn'] ?? '';
    _nikCtrl.text = data['nik'] ?? '';
    _namaCtrl.text = data['nama'] ?? '';
    _npwpCtrl.text = data['npwp'] ?? '';
    _tempatLahirCtrl.text = data['tempat_lahir'] ?? '';
    _noHpCtrl.text = data['no_hp'] ?? '';
    _agama = data['agama'];
    _jenisKelamin = data['jenis_kelamin'];
    _golDarah = data['golongan_darah'];
    if (data['tanggal_lahir'] != null) {
      _selectedDate = DateTime.tryParse(data['tanggal_lahir']);
      if (_selectedDate != null) {
        _tglLahirCtrl.text =
            '${_selectedDate!.day.toString().padLeft(2, '0')}/${_selectedDate!.month.toString().padLeft(2, '0')}/${_selectedDate!.year}';
      }
    }
    final status = data['status_verifikasi'] as String?;
    _isVerified = status == 'diverifikasi';
  }

  Future<void> _pickDate() async {
    final date = await showDatePicker(
      context: context,
      initialDate: _selectedDate ?? DateTime(2005),
      firstDate: DateTime(1950),
      lastDate: DateTime.now(),
    );
    if (date != null) {
      setState(() {
        _selectedDate = date;
        _tglLahirCtrl.text =
            '${date.day.toString().padLeft(2, '0')}/${date.month.toString().padLeft(2, '0')}/${date.year}';
      });
    }
  }

  Future<void> _handleSave() async {
    if (!_formKey.currentState!.validate()) return;

    final data = <String, dynamic>{
      'nisn': _nisnCtrl.text,
      'nik': _nikCtrl.text,
      'nama': _namaCtrl.text,
      if (_npwpCtrl.text.isNotEmpty) 'npwp': _npwpCtrl.text,
      if (_tempatLahirCtrl.text.isNotEmpty) 'tempat_lahir': _tempatLahirCtrl.text,
      if (_selectedDate != null)
        'tanggal_lahir': _selectedDate!.toIso8601String().split('T')[0],
      if (_agama != null) 'agama': _agama,
      if (_jenisKelamin != null) 'jenis_kelamin': _jenisKelamin,
      if (_golDarah != null) 'golongan_darah': _golDarah,
      if (_noHpCtrl.text.isNotEmpty) 'no_hp': _noHpCtrl.text,
    };

    final success = await ref.read(saveTabProvider('profile').notifier).save(data);
    if (success && mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Data profile berhasil disimpan!'),
          backgroundColor: AppColors.success,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    final tabData = ref.watch(tabDataProvider('profile'));
    final saveState = ref.watch(saveTabProvider('profile'));

    // Show save error
    ref.listen(saveTabProvider('profile'), (_, state) {
      if (state.error != null) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(state.error!), backgroundColor: AppColors.error),
        );
      }
    });

    return tabData.when(
      loading: () => const SkeletonLoader(fieldCount: 8),
      error: (err, _) => ErrorRetry(
        message: err.toString(),
        onRetry: () => ref.invalidate(tabDataProvider('profile')),
      ),
      data: (data) {
        if (data != null && _namaCtrl.text.isEmpty) _populateFields(data);

        return _buildForm(saveState);
      },
    );
  }

  Widget _buildForm(SaveTabState saveState) {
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
                PmbTextField(
                  controller: _namaCtrl,
                  label: 'Nama Lengkap *',
                  prefixIcon: Icons.person_outline,
                  enabled: enabled,
                  validator: (v) => (v == null || v.trim().isEmpty) ? 'Nama wajib diisi' : null,
                ),
                PmbTextField(
                  controller: _nikCtrl,
                  label: 'NIK (16 digit) *',
                  prefixIcon: Icons.credit_card_outlined,
                  keyboardType: TextInputType.number,
                  maxLength: 16,
                  enabled: enabled,
                  inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                  validator: (v) {
                    if (v == null || v.isEmpty) return 'NIK wajib diisi';
                    if (v.length != 16) return 'NIK harus 16 digit';
                    return null;
                  },
                ),
                PmbTextField(
                  controller: _nisnCtrl,
                  label: 'NISN (10 digit) *',
                  prefixIcon: Icons.badge_outlined,
                  keyboardType: TextInputType.number,
                  maxLength: 10,
                  enabled: enabled,
                  inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                  validator: (v) {
                    if (v == null || v.isEmpty) return 'NISN wajib diisi';
                    if (v.length != 10) return 'NISN harus 10 digit';
                    return null;
                  },
                ),
                PmbTextField(
                  controller: _npwpCtrl,
                  label: 'NPWP',
                  prefixIcon: Icons.receipt_long_outlined,
                  enabled: enabled,
                ),
                PmbTextField(
                  controller: _tempatLahirCtrl,
                  label: 'Tempat Lahir',
                  prefixIcon: Icons.location_city_outlined,
                  enabled: enabled,
                ),
                PmbTextField(
                  controller: _tglLahirCtrl,
                  label: 'Tanggal Lahir',
                  prefixIcon: Icons.calendar_today_outlined,
                  readOnly: true,
                  enabled: enabled,
                  onTap: enabled ? _pickDate : null,
                  suffix: enabled
                      ? const Icon(Icons.arrow_drop_down, color: AppColors.textSecondary)
                      : null,
                ),
                PmbDropdown(
                  label: 'Agama',
                  value: _agama,
                  prefixIcon: Icons.auto_awesome_outlined,
                  enabled: enabled,
                  items: const [
                    DropdownMenuItem(value: 'Islam', child: Text('Islam')),
                    DropdownMenuItem(value: 'Kristen', child: Text('Kristen')),
                    DropdownMenuItem(value: 'Katolik', child: Text('Katolik')),
                    DropdownMenuItem(value: 'Hindu', child: Text('Hindu')),
                    DropdownMenuItem(value: 'Buddha', child: Text('Buddha')),
                    DropdownMenuItem(value: 'Konghucu', child: Text('Konghucu')),
                  ],
                  onChanged: (v) => setState(() => _agama = v),
                ),
                PmbDropdown(
                  label: 'Jenis Kelamin',
                  value: _jenisKelamin,
                  prefixIcon: Icons.wc_outlined,
                  enabled: enabled,
                  items: const [
                    DropdownMenuItem(value: 'L', child: Text('Laki-laki')),
                    DropdownMenuItem(value: 'P', child: Text('Perempuan')),
                  ],
                  onChanged: (v) => setState(() => _jenisKelamin = v),
                ),
                PmbDropdown(
                  label: 'Golongan Darah',
                  value: _golDarah,
                  prefixIcon: Icons.bloodtype_outlined,
                  enabled: enabled,
                  items: const [
                    DropdownMenuItem(value: 'A', child: Text('A')),
                    DropdownMenuItem(value: 'B', child: Text('B')),
                    DropdownMenuItem(value: 'AB', child: Text('AB')),
                    DropdownMenuItem(value: 'O', child: Text('O')),
                  ],
                  onChanged: (v) => setState(() => _golDarah = v),
                ),
                PmbTextField(
                  controller: _noHpCtrl,
                  label: 'No. HP',
                  hint: '08xxxxxxxxxx',
                  prefixIcon: Icons.phone_outlined,
                  keyboardType: TextInputType.phone,
                  enabled: enabled,
                  inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                  validator: (v) {
                    if (v != null && v.isNotEmpty) {
                      if (!RegExp(r'^08[0-9]{8,11}$').hasMatch(v)) {
                        return 'Format: 08xxxxxxxxxx (10-13 digit)';
                      }
                    }
                    return null;
                  },
                ),
                if (enabled)
                  PmbSaveButton(
                    isLoading: saveState.isLoading,
                    onPressed: _handleSave,
                  ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _verifiedBanner() {
    return Container(
      margin: const EdgeInsets.only(bottom: 16),
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: AppColors.statusVerifiedBg,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: AppColors.statusVerified.withValues(alpha: 0.3)),
      ),
      child: const Row(
        children: [
          Icon(Icons.verified_rounded, color: AppColors.statusVerified, size: 22),
          SizedBox(width: 10),
          Expanded(
            child: Text(
              'Data Anda sudah diverifikasi. Formulir tidak dapat diubah.',
              style: TextStyle(fontSize: 13, fontWeight: FontWeight.w500, color: AppColors.statusVerified),
            ),
          ),
        ],
      ),
    );
  }
}
