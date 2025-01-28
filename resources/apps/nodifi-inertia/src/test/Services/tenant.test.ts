import { getFallbackLogo } from '@/Services/tenant';
import { describe, expect, it } from 'vitest';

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
          enablementV2: true,
          commercialEnablement: true,
          submitToLender: true,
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
          enablementV2: true,
          commercialEnablement: true,
          submitToLender: true,
        },
      },
      'first-mac',
    ],
  ])('returns a valid typed logo', (tenant, expected) => {
    expect(getFallbackLogo(tenant)).toBe(expected);
  });
});
