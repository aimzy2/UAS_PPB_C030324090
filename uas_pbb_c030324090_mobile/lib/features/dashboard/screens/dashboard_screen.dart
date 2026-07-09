import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import '../../../core/theme/app_theme.dart';
import '../../auth/providers/auth_provider.dart';
import '../../biodata/providers/biodata_provider.dart';

class DashboardScreen extends ConsumerWidget {
  const DashboardScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final authState = ref.watch(authProvider);
    final summaryAsync = ref.watch(biodataSummaryProvider);

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: const Text('Beranda'),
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
      ),
      body: RefreshIndicator(
        onRefresh: () async {
          ref.invalidate(biodataSummaryProvider);
        },
        child: SingleChildScrollView(
          physics: const AlwaysScrollableScrollPhysics(),
          padding: const EdgeInsets.all(20),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              // Welcome card
              Container(
                padding: const EdgeInsets.all(20),
                decoration: BoxDecoration(
                  gradient: const LinearGradient(
                    colors: [Color(0xFF1E3A8A), Color(0xFF3B82F6)],
                  ),
                  borderRadius: BorderRadius.circular(20),
                  boxShadow: [
                    BoxShadow(
                      color: AppColors.primary.withValues(alpha: 0.3),
                      blurRadius: 16,
                      offset: const Offset(0, 6),
                    ),
                  ],
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Container(
                          width: 44,
                          height: 44,
                          decoration: BoxDecoration(
                            color: Colors.white.withValues(alpha: 0.2),
                            borderRadius: BorderRadius.circular(14),
                          ),
                          child: const Icon(Icons.school_rounded, color: Colors.white, size: 24),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                'Selamat Datang!',
                                style: TextStyle(color: Colors.white.withValues(alpha: 0.8), fontSize: 13),
                              ),
                              Text(
                                authState.user?['name'] ?? 'Mahasiswa',
                                style: const TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.w700),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    // No Pendaftaran
                    summaryAsync.when(
                      data: (s) => Container(
                        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                        decoration: BoxDecoration(
                          color: Colors.white.withValues(alpha: 0.15),
                          borderRadius: BorderRadius.circular(10),
                        ),
                        child: Row(
                          children: [
                            const Icon(Icons.confirmation_number_outlined, color: Colors.white70, size: 16),
                            const SizedBox(width: 8),
                            Text(
                              s['no_pendaftaran'] ?? '-',
                              style: const TextStyle(color: Colors.white, fontSize: 14, fontWeight: FontWeight.w600, letterSpacing: 1),
                            ),
                          ],
                        ),
                      ),
                      loading: () => const SizedBox.shrink(),
                      error: (_, __) => const SizedBox.shrink(),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 24),

              // Progress section
              summaryAsync.when(
                data: (summary) => _buildProgressCard(context, summary),
                loading: () => const Center(child: CircularProgressIndicator()),
                error: (err, _) => Card(
                  child: Padding(
                    padding: const EdgeInsets.all(20),
                    child: Column(
                      children: [
                        const Icon(Icons.error_outline, color: AppColors.error, size: 32),
                        const SizedBox(height: 8),
                        Text(err.toString(), textAlign: TextAlign.center, style: const TextStyle(fontSize: 13)),
                        const SizedBox(height: 12),
                        OutlinedButton(
                          onPressed: () => ref.invalidate(biodataSummaryProvider),
                          child: const Text('Coba Lagi'),
                        ),
                      ],
                    ),
                  ),
                ),
              ),
              const SizedBox(height: 20),

              // Action button
              ElevatedButton.icon(
                onPressed: () => context.push('/biodata'),
                icon: const Icon(Icons.edit_document, size: 20),
                label: const Text('Isi / Edit Formulir Biodata'),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildProgressCard(BuildContext context, Map<String, dynamic> summary) {
    final totalPct = (summary['total_percentage'] as num?)?.toDouble() ?? 0;
    final completedTabs = summary['completed_tabs'] ?? 0;
    final totalTabs = summary['total_tabs'] ?? 5;
    final status = summary['status_verifikasi'] as String? ?? 'menunggu';
    final isComplete = summary['is_complete'] == true;
    final tabs = summary['tabs'] as Map<String, dynamic>? ?? {};

    final (Color badgeBg, Color badgeFg, String badgeLabel, IconData badgeIcon) = switch (status) {
      'diverifikasi' => (AppColors.statusVerifiedBg, AppColors.statusVerified, 'Diverifikasi', Icons.check_circle_outline_rounded),
      'ditolak' => (AppColors.statusDitolakBg, AppColors.statusDitolak, 'Ditolak', Icons.cancel_outlined),
      _ => (AppColors.statusMenungguBg, AppColors.statusMenunggu, 'Menunggu Verifikasi', Icons.schedule_rounded),
    };

    return Card(
      child: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                const Text('Kelengkapan Data', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w700, color: AppColors.textPrimary)),
                const Spacer(),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                  decoration: BoxDecoration(color: badgeBg, borderRadius: BorderRadius.circular(20)),
                  child: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Icon(badgeIcon, size: 14, color: badgeFg),
                      const SizedBox(width: 4),
                      Text(badgeLabel, style: TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: badgeFg)),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 14),
            // Progress bar
            ClipRRect(
              borderRadius: BorderRadius.circular(6),
              child: LinearProgressIndicator(
                value: totalPct / 100,
                minHeight: 10,
                backgroundColor: AppColors.border,
                valueColor: AlwaysStoppedAnimation(
                  isComplete ? AppColors.statusVerified : AppColors.primary,
                ),
              ),
            ),
            const SizedBox(height: 8),
            Text(
              '$completedTabs dari $totalTabs bagian lengkap (${totalPct.toInt()}%)',
              style: const TextStyle(fontSize: 13, color: AppColors.textSecondary),
            ),
            const SizedBox(height: 16),
            // Tab statuses
            ...['profile', 'alamat', 'ortu', 'sekolah', 'biaya'].map((key) {
              final tab = tabs[key] as Map<String, dynamic>?;
              final pct = (tab?['percentage'] as num?)?.toDouble() ?? 0;
              final label = switch (key) {
                'profile' => 'Data Diri',
                'alamat' => 'Alamat',
                'ortu' => 'Orang Tua',
                'sekolah' => 'Sekolah',
                'biaya' => 'Biaya Hidup',
                _ => key,
              };
              final icon = switch (key) {
                'profile' => Icons.person_outline_rounded,
                'alamat' => Icons.home_outlined,
                'ortu' => Icons.family_restroom_rounded,
                'sekolah' => Icons.school_outlined,
                'biaya' => Icons.account_balance_wallet_outlined,
                _ => Icons.circle,
              };
              return Padding(
                padding: const EdgeInsets.only(bottom: 8),
                child: Row(
                  children: [
                    Icon(icon, size: 18, color: pct >= 100 ? AppColors.statusVerified : AppColors.textSecondary),
                    const SizedBox(width: 10),
                    Expanded(child: Text(label, style: const TextStyle(fontSize: 13))),
                    pct >= 100
                        ? const Icon(Icons.check_circle, size: 18, color: AppColors.statusVerified)
                        : Text('${pct.toInt()}%', style: const TextStyle(fontSize: 12, color: AppColors.textSecondary)),
                  ],
                ),
              );
            }),
          ],
        ),
      ),
    );
  }
}
