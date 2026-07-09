import 'package:flutter_test/flutter_test.dart';
import 'package:uas_pbb_c030324090_mobile/main.dart';

void main() {
  testWidgets('App should render', (WidgetTester tester) async {
    await tester.pumpWidget(const PMBApp());
    expect(find.text('PMB'), findsOneWidget);
  });
}
