import { some } from 'lodash';

export const features = {
  selectAppOwnerOthers: (user: App.Data.UserData) => user.userSettings?.canSelectAppOwnerOthers,
  selectAppOwnerOwn: (user: App.Data.UserData) => user.userSettings?.canSelectAppOwnerOwn,
  selectIntegrations: (user: App.Data.UserData) => user.userSettings?.canSelectIntegrations,
  selectAppCommercialFunding: (user: App.Data.UserData) => user.userSettings?.canSelectAppCommercialFunding,
  selectAppCommercialAsset: (user: App.Data.UserData) => user.userSettings?.canSelectAppCommercialAsset,
  selectAppConsumerAsset: (user: App.Data.UserData) => user.userSettings?.canSelectAppConsumerAsset,
  selectAppConsumerPersonal: (user: App.Data.UserData) => user.userSettings?.canSelectAppConsumerPersonal,
  selectTickNFlick: (user: App.Data.UserData) => user.userSettings?.canSelectTnf,
  selectScenario: (user: App.Data.UserData) => user.userSettings?.canSelectScenario,
  selectQuote: (user: App.Data.UserData) => user.userSettings?.canSelectQuote,
  selectCreditPapers: (user: App.Data.UserData) => user.userSettings?.canSelectCreditPapers,
  selectGroupSettings: (user: App.Data.UserData) => user.userSettings?.canViewGroups,
} as const;

/**
 * When an array of features is passed in only one must return true for the feature to be displayed.
 *
 */
export function withFeature(feature: Feature | Feature[], user: App.Data.UserData): boolean {
  if (Array.isArray(feature)) {
    return some(feature, (feat) => features[feat](user));
  }
  return features[feature](user);
}

export type Feature = keyof typeof features;
