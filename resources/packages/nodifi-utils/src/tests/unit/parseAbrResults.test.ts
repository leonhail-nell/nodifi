import { describe, expect, it } from 'vitest';
import { parseAbrResults } from '../../parseAbrResults';

describe('parseAbrResults function', () => {
  it('should return undefined when data is undefined', () => {
    expect(parseAbrResults()).toBeUndefined();
  });

  it('should return abr search result parsed data', () => {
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
    expect(parseAbrResults(data)).toMatchObject([
      {
        id: expect.any(String),
        name: 'Gusikowski - Berge',
        abn: '19 924 040 457 056',
        type: 'Other Name',
        status: 'Active',
        state: 'VIC',
        postcode: '5293622693986716',
      },
      {
        id: expect.any(String),
        name: 'Sauer, Kihn and Cruickshank',
        abn: '986 736 821 805 727',
        type: 'Other Name',
        status: 'Cancelled',
        state: 'WA',
        postcode: '4776990936662486',
      },
    ]);
  });

  it('should return abr name search result parsed data', () => {
    const data = [
      {
        recordLastUpdatedDate: '2024-05-12',
        ABN: [
          {
            identifierValue: '23668565008',
            isCurrentIndicator: 'Yes',
            replacedIdentifierValue: null,
            replacedFrom: null,
          },
        ],
        entityStatus: [
          {
            entityStatusCode: 'Active',
            effectiveFrom: '2023-06-07',
            effectiveTo: null,
          },
        ],
        ASICNumber: '668565008',
        entityType: {
          entityTypeCode: 'PRV',
          entityDescription: 'Australian Private Company',
        },
        goodsAndServicesTax: [
          {
            effectiveFrom: '2023-06-07',
            effectiveTo: null,
          },
        ],
        legalName: [],
        mainName: [
          {
            effectiveFrom: '2023-08-02',
            effectiveTo: null,
            effectiveToBlank: null,
            organisationName: 'VISIONFORHOBART PTY LTD',
          },
          {
            effectiveFrom: '2023-06-07',
            effectiveTo: '2023-08-02',
            effectiveToBlank: null,
            organisationName: 'LOAN MARKET (TAS) PTY LTD',
          },
        ],
        mainTradingName: [],
        otherTradingName: [],
        mainBusinessPhysicalAddress: [
          {
            effectiveFrom: '2023-06-07',
            effectiveTo: null,
            stateCode: 'TAS',
            postcode: '7052',
          },
        ],
        mainPostalPhysicalAddress: null,
        businessName: [],
        ACNCRegistration: [],
      },
    ];

    expect(parseAbrResults(data)).toMatchObject([
      {
        id: expect.any(String),
        name: 'VISIONFORHOBART PTY LTD',
        abn: '23 668 565 008',
        type: 'Entity Name',
        status: 'Active',
        state: 'TAS',
        postcode: '7052',
      },
    ]);
  });
});
