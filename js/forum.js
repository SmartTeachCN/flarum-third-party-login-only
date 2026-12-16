module.exports = {};
app.initializers.add('v17development-third-party-login-only', () => {
  const { extend } = flarum.reg.get('core', 'common/extend');
  extend('flarum/forum/components/LogInModal', 'fields', function (items) {
    if (app.forum.attribute('fofOauthOnly') && !app.forum.attribute('fof-oauth')?.length && !this.fofOauthShowPasswordLogin) {
      items.add('identityMaintenance', m('p', { role: 'status' }, app.translator.trans('stcn-identity.forum.unavailable')), 100);
    }
  });
});
