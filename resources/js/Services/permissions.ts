export default class Permissions {
  public static canSelectAppOwnerOthers(user: App.Data.UserData) {
    return user.userSettings?.canSelectAppOwnerOthers;
  }

  public static canSelectAppOwnerOwn(user: App.Data.UserData) {
    return user.userSettings?.canSelectAppOwnerOwn;
  }

  public static canSelectIntegrations(user: App.Data.UserData) {
    return user.userSettings?.canSelectIntegrations;
  }
}
