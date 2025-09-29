export function useEcho() {
    function channelForWallet(app, walletId) {
      // expects Echo instance on globalProperties as $echo
      return app.config.globalProperties.$echo?.private(`wallet.${walletId}`);
    }

    function listen(app, walletId, eventName, cb) {
      const channel = channelForWallet(app, walletId);
      if (!channel) return () => {};
      channel.listen('.' + eventName, (payload) => cb(payload));
      // return unsubscribe
      return () => channel.stopListening('.' + eventName);
    }

    return {
      channelForWallet,
      listen,
    };
  }
