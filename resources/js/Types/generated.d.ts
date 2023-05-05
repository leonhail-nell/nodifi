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
declare namespace App.Data.GlassGuide {
export type GlassGuidePageRequestData = {
year?: string;
manufacturer?: string;
model?: string;
variant?: string;
nvic?: string;
};
}
declare namespace App.Data.GlassGuide.Client {
export type ManufacturerData = {
code: string;
name: string;
};
export type ModelData = {
};
export type VariantData = {
};
}
