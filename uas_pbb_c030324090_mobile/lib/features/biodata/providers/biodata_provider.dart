import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../data/biodata_repository.dart';

// =========================================================
// SUMMARY PROVIDER — progress bar + status verifikasi
// =========================================================

final biodataSummaryProvider =
    AsyncNotifierProvider<BiodataSummaryNotifier, Map<String, dynamic>>(
  BiodataSummaryNotifier.new,
);

class BiodataSummaryNotifier extends AsyncNotifier<Map<String, dynamic>> {
  @override
  Future<Map<String, dynamic>> build() => _fetch();

  Future<Map<String, dynamic>> _fetch() {
    final repo = ref.read(biodataRepositoryProvider);
    return repo.getSummary();
  }

  Future<void> refresh() async {
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(_fetch);
  }
}

// =========================================================
// TAB DATA PROVIDER — fetch & save per tab
// =========================================================

final tabDataProvider = AsyncNotifierProvider.family<TabDataNotifier,
    Map<String, dynamic>?, String>(
  TabDataNotifier.new,
);

class TabDataNotifier
    extends FamilyAsyncNotifier<Map<String, dynamic>?, String> {
  @override
  Future<Map<String, dynamic>?> build(String arg) => _fetch();

  Future<Map<String, dynamic>?> _fetch() {
    final repo = ref.read(biodataRepositoryProvider);
    return repo.getTab(arg);
  }

  Future<void> refresh() async {
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(_fetch);
  }
}

// =========================================================
// SAVE TAB PROVIDER — handles save operation + loading state
// =========================================================

class SaveTabState {
  final bool isLoading;
  final String? error;
  final String? successMessage;

  const SaveTabState({this.isLoading = false, this.error, this.successMessage});

  SaveTabState copyWith({bool? isLoading, String? error, String? successMessage}) {
    return SaveTabState(
      isLoading: isLoading ?? this.isLoading,
      error: error,
      successMessage: successMessage,
    );
  }
}

final saveTabProvider =
    StateNotifierProvider.family<SaveTabNotifier, SaveTabState, String>(
  (ref, tab) => SaveTabNotifier(ref, tab),
);

class SaveTabNotifier extends StateNotifier<SaveTabState> {
  final Ref _ref;
  final String _tab;

  SaveTabNotifier(this._ref, this._tab) : super(const SaveTabState());

  Future<bool> save(Map<String, dynamic> data) async {
    state = const SaveTabState(isLoading: true);

    try {
      final repo = _ref.read(biodataRepositoryProvider);
      final result = await repo.saveTab(_tab, data);

      // Refresh tab data & summary
      _ref.invalidate(tabDataProvider(_tab));
      _ref.read(biodataSummaryProvider.notifier).refresh();

      state = SaveTabState(
        successMessage: result['message'] ?? 'Data berhasil disimpan.',
      );
      return true;
    } catch (e) {
      state = SaveTabState(error: e.toString());
      return false;
    }
  }

  void clearMessages() {
    state = const SaveTabState();
  }
}
