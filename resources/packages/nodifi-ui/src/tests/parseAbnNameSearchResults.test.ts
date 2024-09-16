import { parseAbnNameSearchResults } from '@/utils';
import { describe, expect, it } from 'vitest';

describe('parseAbnNameSearchResults function', () => {
  it('should return undefined when data is undefined', () => {
    expect(parseAbnNameSearchResults()).toBeUndefined();
  });

  it('should return search result parsed data', () => {
    const data = [
      {
        ABN: [
          {
            identifierValue: '19924040457056',
            identifierStatus: 'Active',
          },
        ],
        legalName: [
          {
            fullName: 'Gusikowski - Berge',
            givenName: "Rath - O'Kon",
            otherGivenName: 'Hintz Inc',
            familyName: 'Klein, Becker and Parker',
            score: 2,
            isCurrentIndicator: null,
          },
        ],
        mainName: [],
        mainTradingName: [],
        otherTradingName: [],
        PBIEName: [],
        AWEFName: [],
        businessName: [],
        dgrFundName: [],
        mainBusinessPhysicalAddress: [
          {
            isCurrentIndicator: null,
            stateCode: 'VIC',
            postcode: '5293622693986716',
          },
        ],
      },
      {
        ABN: [
          {
            identifierValue: '986736821805727',
            identifierStatus: 'Cancelled',
          },
        ],
        legalName: [
          {
            fullName: 'Sauer, Kihn and Cruickshank',
            givenName: 'Abbott, West and Franey',
            otherGivenName: 'Dare, Moore and Hills',
            familyName: 'Crist, Gorczany and Hilll',
            score: 0,
            isCurrentIndicator: null,
          },
        ],
        mainName: [],
        mainTradingName: [],
        otherTradingName: [],
        PBIEName: [],
        AWEFName: [],
        businessName: [],
        dgrFundName: [],
        mainBusinessPhysicalAddress: [
          {
            isCurrentIndicator: null,
            stateCode: 'WA',
            postcode: '4776990936662486',
          },
        ],
      },
    ];
    expect(parseAbnNameSearchResults(data)).toMatchObject([
      {
        name: 'Gusikowski - Berge',
        abn: '19 924 040 457 056',
        type: 'Other Name',
        status: 'Active',
        state: 'VIC',
        postcode: '5293622693986716',
      },
      {
        name: 'Sauer, Kihn and Cruickshank',
        abn: '986 736 821 805 727',
        type: 'Other Name',
        status: 'Cancelled',
        state: 'WA',
        postcode: '4776990936662486',
      },
    ]);
  });
});
