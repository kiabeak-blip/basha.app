import 'dart:async';
import 'dart:convert';
import 'package:web_socket_channel/web_socket_channel.dart';

// NOTE: swap in the `laravel_echo` + `pusher_channels_flutter` packages
// for production — this stub shows the shape/contract only.

/// Minimal Reverb/Pusher-protocol websocket client.
/// Each flavor subscribes to a different private channel:
///   server  -> private-server.{userId}
///   kitchen -> private-kitchen.{branchId}
///   cashier -> private-cashier.{branchId}
///
/// Auto-reconnects on drop — shop-floor wifi is not reliable,
/// so this must never leave a screen silently stale.
class SocketService {
  SocketService({required this.wsUrl, required this.channelName});

  final String wsUrl;
  final String channelName;
  WebSocketChannel? _channel;
  final _controller = StreamController<Map<String, dynamic>>.broadcast();

  Stream<Map<String, dynamic>> get events => _controller.stream;

  void connect() {
    _channel = WebSocketChannel.connect(Uri.parse(wsUrl));
    _channel!.stream.listen(
      (raw) {
        final data = jsonDecode(raw as String) as Map<String, dynamic>;
        _controller.add(data);
      },
      onDone: _reconnect,
      onError: (_) => _reconnect(),
    );
  }

  void _reconnect() {
    Future.delayed(const Duration(seconds: 3), connect);
  }

  void dispose() {
    _channel?.sink.close();
    _controller.close();
  }
}
