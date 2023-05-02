declare namespace App.Data {
  export type TenantData = {
    id: string;
    name: string;
    domain: string;
    theme: App.Data.TenantThemeData;
  };
  export type TenantThemeData = {
    logo: string;
    primaryColour: string;
    secondaryColour: string;
    tertiaryColour: string;
  };
  export type UserData = {
    id: string;
    name: string;
    username: string;
    email: string;
  };
}
