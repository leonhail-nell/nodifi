import i18n from "i18next";
import { initReactI18next } from "react-i18next";
import { z } from "zod";
import { zodI18nMap } from "zod-i18n-map";
import en from "./locales/en";
import translation from "zod-i18n-map/locales/en/zod.json";

const defaultNS = "en";
const resources = {
  en,
};

declare module "i18next" {
  interface CustomTypeOptions {
    defaultNS: typeof defaultNS;
    resources: (typeof resources)["en"];
  }
}

i18n.use(initReactI18next).init({
  interpolation: {
    escapeValue: false,
  },
  lng: "en",
  defaultNS,
  resources,
});
z.setErrorMap(zodI18nMap);

export default i18n;
export { I18nextProvider } from "react-i18next";
export { t } from "i18next";
export { translation as zodTranslation };
