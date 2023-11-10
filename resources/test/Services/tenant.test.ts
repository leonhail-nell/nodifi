import { describe, expect, it } from 'vitest';
import { getFallbackLogo } from '../../js/Services/tenant';

describe('fallbackLogo', () => {
  it.each([
    [
      {
        id: '',
        name: '',
        subdomain: '',
        nodifiCloudUrl: '',
        nodifiDataUrl: '',
        theme: {
          logo: 'notalogo',
          primaryColour: '',
          secondaryColour: '',
          tertiaryColour: '',
          sidebarColour: '',
          sidebarTextColour: '',
        },
        features: {
          brokerBible: false,
          serviceabilityCalculator: false,
          fillApplication: false,
          loginWithMyCrm: false,
        },
      },
      'nodifi',
    ],
    [
      {
        id: '',
        name: '',
        subdomain: '',
        nodifiCloudUrl: '',
        nodifiDataUrl: '',
        theme: {
          logo: 'first-mac',
          primaryColour: '',
          secondaryColour: '',
          tertiaryColour: '',
          sidebarColour: '',
          sidebarTextColour: '',
        },
        features: {
          brokerBible: false,
          serviceabilityCalculator: false,
          fillApplication: false,
          loginWithMyCrm: false,
        },
      },
      'first-mac',
    ],
  ])('returns a valid typed logo', (tenant, expected) => {
    expect(getFallbackLogo(tenant)).toBe(expected);
  });
});
