import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import '../../../core/theme/app_theme.dart';
import '../../auth/providers/auth_provider.dart';
import '../providers/biodata_provider.dart';
import 'tabs/profile_tab.dart';
import 'tabs/alamat_tab.dart';
import 'tabs/ortu_tab.dart';
import 'tabs/sekolah_tab.dart';
import 'tabs/biaya_tab.dart';

class BiodataScreen extends ConsumerStatefulWidget {
  const BiodataScreen({super.key});

  @override
  ConsumerState<BiodataScreen> createState() => _BiodataScreenState();
}

class _BiodataScreenState extends ConsumerState<BiodataScreen>
    with TickerProviderStateMixin {
  late TabController _tabController;

  static const _tabs = [
    _TabInfo('Profile', Icons.person_outline_rounded),
    _TabInfo('Alamat', Icons.home_outlined),
    _TabInfo('Orang Tua', Icons.family_restroom_rounded),
    _TabInfo('Sekolah', Icons.school_outlined),
    _TabInfo('Biaya', Icons.account_balance_wallet_outlined),
  ];

  static const _tabKeys = ['profile', 'alamat', 'ortu', 'sekolah', 'biaya'];

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: _tabs.length, vsync: this);
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final summaryAsync = ref.watch(biodataSummaryProvider);

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: const Text('Formulir Pendaftaran'),
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_rounded),
          onPressed: () => context.go('/dashboard'),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.logout_rounded, size: 22),
            tooltip: 'Logout',
            onPressed: () async {
              await ref.read(authProvider.notifier).logout();
              if (context.mounted) context.go('/login');
            },
          ),
        ],
        bottom: PreferredSize(
          preferredSize: const Size.fromHeight(110),
          child: Column(
            children: [
              // Progress bar + Status badge
              _buildProgressSection(summaryAsync),
              // Tab bar
              _buildTabBar(summaryAsync),
            ],
          ),
        ),
      ),
      body: TabBarView(
        controller: _tabController,
        children: const [
          ProfileTab(),
          AlamatTab(),
          OrtuTab(),
          SekolahTab(),
          BiayaTab(),
        ],
      ),
    );
  }

  Widget _buildProgressSection(AsyncValue<Map<String, dynamic>> summaryAsync) {
    return summaryAsync.when(
      data: (summary) {
        final totalPct = (summary['total_percentage'] as num?)?.toDouble() ?? 0;
        final completedTabs = summary['completed_tabs'] ?? 0;
        final totalTabs = summary['total_tabs'] ?? 5;
        final status = summary['status_verifikasi'] as String? ?? 'menunggu';
        final catatan = summary['catatan_verifikasi'] as String?;

        return Container(
          width: double.infinity,
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
          color: AppColors.surface,
          child: Column(
            children: [
              // Progress bar
              Row(
                children: [
                  Expanded(
                    child: ClipRRect(
                      borderRadius: BorderRadius.circular(6),
                      child: LinearProgressIndicator(
                        value: totalPct / 100,
                        minHeight: 8,
                        backgroundColor: AppColors.border,
                        valueColor: AlwaysStoppedAnimation(
                          totalPct >= 100 ? AppColors.statusVerified : AppColors.primary,
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Text(
                    '${totalPct.toInt()}%',
                    style: TextStyle(
                      fontSize: 13,
                      fontWeight: FontWeight.w700,
                      color: totalPct >= 100 ? AppColors.statusVerified : AppColors.primary,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 4),
              Row(
                children: [
                  Text(
                    '$completedTabs dari $totalTabs bagian lengkap',
                    style: const TextStyle(fontSize: 12, color: AppColors.textSecondary),
                  ),
                  const Spacer(),
                  _statusBadge(status),
                ],
              ),
              // Catatan admin (jika ditolak)
              if (status == 'ditolak' && catatan != null && catatan.isNotEmpty)
                Container(
                  width: double.infinity,
                  margin: const EdgeInsets.only(top: 6),
                  padding: const EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: AppColors.statusDitolakBg,
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Row(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Icon(Icons.info_outline, size: 16, color: AppColors.statusDitolak),
                      const SizedBox(width: 8),
                      Expanded(
                        child: Text(
                          catatan,
                          style: const TextStyle(fontSize: 12, color: AppColors.statusDitolak),
                        ),
                      ),
                    ],
                  ),
                ),
            ],
          ),
        );
      },
      loading: () => const LinearProgressIndicator(),
      error: (_, __) => const SizedBox.shrink(),
    );
  }

  Widget _statusBadge(String status) {
    final (Color bg, Color fg, String label, IconData icon) = switch (status) {
      'diverifikasi' => (
        AppColors.statusVerifiedBg,
        AppColors.statusVerified,
        'Diverifikasi',
        Icons.check_circle_outline_rounded,
      ),
      'ditolak' => (
        AppColors.statusDitolakBg,
        AppColors.statusDitolak,
        'Ditolak',
        Icons.cancel_outlined,
      ),
      _ => (
        AppColors.statusMenungguBg,
        AppColors.statusMenunggu,
        'Menunggu',
        Icons.schedule_rounded,
      ),
    };

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(
        color: bg,
        borderRadius: BorderRadius.circular(20),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 14, color: fg),
          const SizedBox(width: 4),
          Text(label, style: TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: fg)),
        ],
      ),
    );
  }

  Widget _buildTabBar(AsyncValue<Map<String, dynamic>> summaryAsync) {
    // Extract completed tabs from summary
    Map<String, dynamic>? tabsData;
    summaryAsync.whenData((summary) {
      tabsData = summary['tabs'] as Map<String, dynamic>?;
    });

    return TabBar(
      controller: _tabController,
      isScrollable: true,
      tabAlignment: TabAlignment.start,
      labelColor: AppColors.primary,
      unselectedLabelColor: AppColors.textSecondary,
      indicatorColor: AppColors.primary,
      indicatorWeight: 3,
      labelStyle: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600),
      unselectedLabelStyle: const TextStyle(fontSize: 12, fontWeight: FontWeight.w500),
      padding: const EdgeInsets.symmetric(horizontal: 8),
      tabs: List.generate(_tabs.length, (i) {
        final tab = _tabs[i];
        final tabKey = _tabKeys[i];
        final isComplete = tabsData != null &&
            tabsData![tabKey] != null &&
            (tabsData![tabKey]['percentage'] as num?) == 100;

        return Tab(
          child: Row(
            mainAxisSize: MainAxisSize.min,
            children: [
              Icon(tab.icon, size: 16),
              const SizedBox(width: 6),
              Text(tab.label),
              if (isComplete) ...[
                const SizedBox(width: 4),
                const Icon(Icons.check_circle, size: 14, color: AppColors.statusVerified),
              ],
            ],
          ),
        );
      }),
    );
  }
}

class _TabInfo {
  final String label;
  final IconData icon;
  const _TabInfo(this.label, this.icon);
}
