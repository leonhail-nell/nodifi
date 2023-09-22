import { describe, expect, test } from 'vitest';
import { withFeature } from './../../js/Services/features';

describe('Feature Service', () => {
  const userWithFeatures = {
    id: 0,
    name: 'user',
    username: 'username',
    email: 'user@nodifi.com.au',
    groups: [],
    userSettings: {
      bid: false,
      b2b: false,
      assister: false,
      lockedRate: null,
      lockedDiscount: null,
      canSubmitAppOwn: false,
      canSubmitAppOthers: false,
      canSelectAppOwnerOwn: true,
      canSelectAppOwnerOthers: true,
      attachToUsersOnApplicationsCreated: false,
      attachToUsersOnApplicationsUpdated: false,
      canSelectApplication: false,
      canSelectQuote: true,
      canSelectTnf: true,
      canSelectScenario: true,
      canSelectAppConsumerAsset: true,
      canSelectAppConsumerPersonal: true,
      canSelectAppCommercialAsset: true,
      canSelectAppCommercialFunding: false,
      canSelectAppInspector: false,
      canSelectIntegrations: true,
      assetBroker: false,
    },
    defaultGroup: null,
  };

  const userWithoutFeatures = {
    id: 0,
    name: 'user',
    username: 'username',
    email: 'user@nodifi.com.au',
    groups: [],
    userSettings: {
      bid: false,
      b2b: false,
      assister: false,
      lockedRate: null,
      lockedDiscount: null,
      canSubmitAppOwn: false,
      canSubmitAppOthers: false,
      canSelectAppOwnerOwn: false,
      canSelectAppOwnerOthers: false,
      attachToUsersOnApplicationsCreated: false,
      attachToUsersOnApplicationsUpdated: false,
      canSelectApplication: false,
      canSelectQuote: false,
      canSelectTnf: false,
      canSelectScenario: false,
      canSelectAppConsumerAsset: false,
      canSelectAppConsumerPersonal: false,
      canSelectAppCommercialAsset: false,
      canSelectAppCommercialFunding: false,
      canSelectAppInspector: false,
      canSelectIntegrations: false,
      assetBroker: false,
    },
    defaultGroup: null,
  };

  test.each`
    a                                                | b                      | expected
    ${'selectQuote'}                                 | ${userWithFeatures}    | ${true}
    ${'selectTickNFlick'}                            | ${userWithFeatures}    | ${true}
    ${'selectScenario'}                              | ${userWithFeatures}    | ${true}
    ${'selectIntegrations'}                          | ${userWithFeatures}    | ${true}
    ${'selectAppOwnerOthers'}                        | ${userWithFeatures}    | ${true}
    ${'selectAppOwnerOwn'}                           | ${userWithFeatures}    | ${true}
    ${'selectAppConsumerAsset'}                      | ${userWithFeatures}    | ${true}
    ${'selectAppConsumerPersonal'}                   | ${userWithFeatures}    | ${true}
    ${'selectAppCommercialAsset'}                    | ${userWithFeatures}    | ${true}
    ${['selectAppCommercialFunding']}                | ${userWithFeatures}    | ${false}
    ${['selectAppCommercialFunding', 'selectQuote']} | ${userWithFeatures}    | ${true}
    ${[]}                                            | ${userWithFeatures}    | ${false}
    ${'selectQuote'}                                 | ${userWithoutFeatures} | ${false}
    ${'selectTickNFlick'}                            | ${userWithoutFeatures} | ${false}
    ${'selectScenario'}                              | ${userWithoutFeatures} | ${false}
    ${'selectIntegrations'}                          | ${userWithoutFeatures} | ${false}
    ${'selectAppOwnerOthers'}                        | ${userWithoutFeatures} | ${false}
    ${'selectAppOwnerOwn'}                           | ${userWithoutFeatures} | ${false}
    ${'selectAppConsumerAsset'}                      | ${userWithoutFeatures} | ${false}
    ${'selectAppConsumerPersonal'}                   | ${userWithoutFeatures} | ${false}
    ${'selectAppCommercialAsset'}                    | ${userWithoutFeatures} | ${false}
    ${'selectAppCommercialFunding'}                  | ${userWithoutFeatures} | ${false}
  `('withFeature($a, user) -> $expected', ({ a, b, expected }) => {
    expect(withFeature(a, b)).toBe(expected);
  });
});
