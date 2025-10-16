import { AbnBusinessDetails } from '@nodifi/types';
import { describe, expect, it } from 'vitest';
import { getAbnHistoricalEntityTable } from '../../abnLookup';

describe('getAbnHistoricalEntityTable function', () => {
  it('should return historical entity data', () => {
    const AbnBusinessDetailsKeyName = {
      abn: 'abn',
      acn: 'acn',
      entityName: 'entity-name',
      entityType: 'entity-type',
      abnStatus: 'abn-status',
      gstStatus: 'gst-status',
      address: 'address',
      businessName: 'business-name',
    } as const;

    const AbnBusinessDetailsHistorical: AbnBusinessDetails[] = [
      { text: 'Entity Name', key: 'mainName', keyName: AbnBusinessDetailsKeyName.entityName },
      { text: 'ABN Status', key: 'entityStatus', keyName: AbnBusinessDetailsKeyName.abnStatus },
      { text: 'GST Status', key: 'goodsAndServicesTax', keyName: AbnBusinessDetailsKeyName.gstStatus },
      {
        text: 'Main Business Location',
        key: 'mainBusinessPhysicalAddress',
        keyName: AbnBusinessDetailsKeyName.address,
      },
      { text: 'Business Name(s)', key: 'businessName', keyName: AbnBusinessDetailsKeyName.businessName },
    ];

    const AbnBusinessDetails = {
      recordLastUpdatedDate: '2024-03-07T12:12:46.539Z',
      ABN: [
        {
          identifierValue: '1994314929607209',
          isCurrentIndicator: null,
          replacedIdentifierValue: null,
          replacedFrom: 'Sun Jan 16 2022',
        },
      ],
      entityStatus: [
        {
          entityStatusCode: 'Active',
          effectiveFrom: 'Thu Jan 01 2015',
          effectiveTo: 'Mon Feb 07 2022',
        },
        {
          entityStatusCode: 'Active',
          effectiveFrom: 'Sun Oct 18 2020',
          effectiveTo: 'Fri May 04 2018',
        },
      ],
      ASICNumber: '5568974285075774',
      entityType: {
        entityTypeCode: '9-brQTTkZ8',
        entityDescription: 'lRi;_OE;/R',
      },
      goodsAndServicesTax: [
        {
          effectiveFrom: 'Mon May 06 2019',
          effectiveTo: 'Thu Mar 07 2024',
        },
        {
          effectiveFrom: 'Sun Nov 27 2016',
          effectiveTo: 'Thu Sep 19 2019',
        },
      ],
      legalName: [
        {
          effectiveFrom: 'Sun Jan 25 2015',
          effectiveTo: null,
          fullName: 'Stamm, Jones and Lesch',
          givenName: 'Kovacek - Lockman',
          otherGivenName: 'Metz Inc',
          familyName: 'Schiller, Brakus and Medhurst',
        },
        {
          effectiveFrom: 'Mon May 02 2016',
          effectiveTo: null,
          fullName: 'Jast - Boyle',
          givenName: 'Kling LLC',
          otherGivenName: 'Schaden Inc',
          familyName: 'Effertz - Anderson',
        },
        {
          effectiveFrom: 'Thu Jun 22 2023',
          effectiveTo: 'Thu May 19 2022',
          fullName: 'Swaniawski and Sons',
          givenName: 'Will Group',
          otherGivenName: 'McCullough, Gleason and Hahn',
          familyName: 'Kautzer and Sons',
        },
        {
          effectiveFrom: 'Thu Apr 01 2021',
          effectiveTo: null,
          fullName: 'Abbott and Sons',
          givenName: 'Stroman - Watsica',
          otherGivenName: 'Medhurst - Goldner',
          familyName: 'Renner and Sons',
        },
        {
          effectiveFrom: 'Thu Jun 18 2020',
          effectiveTo: null,
          fullName: 'Bins Inc',
          givenName: 'Ziemann Inc',
          otherGivenName: 'Hand LLC',
          familyName: 'Kertzmann, Marks and Legros',
        },
      ],
      mainName: [
        {
          effectiveFrom: 'Tue Feb 23 2021',
          effectiveTo: 'Mon Sep 27 2021',
          effectiveToBlank: null,
          organisationName: 'Thiel - Langworth',
        },
        {
          effectiveFrom: 'Fri Sep 20 2019',
          effectiveTo: 'Mon Apr 03 2023',
          effectiveToBlank: null,
          organisationName: 'Schmitt, Pouros and Baumbach',
        },
      ],
      mainTradingName: [
        {
          effectiveFrom: 'Tue May 12 2015',
          effectiveTo: null,
          effectiveToBlank: null,
          organisationName: 'Bernhard Inc',
        },
        {
          effectiveFrom: 'Wed Feb 15 2017',
          effectiveTo: 'Sat Feb 06 2021',
          effectiveToBlank: null,
          organisationName: 'Schamberger and Sons',
        },
        {
          effectiveFrom: 'Thu Apr 29 2021',
          effectiveTo: 'Sun Apr 19 2020',
          effectiveToBlank: null,
          organisationName: 'Frami - Ebert',
        },
        {
          effectiveFrom: 'Mon Mar 09 2020',
          effectiveTo: 'Tue Sep 15 2020',
          effectiveToBlank: null,
          organisationName: 'Huels Inc',
        },
        {
          effectiveFrom: 'Thu Jul 02 2020',
          effectiveTo: null,
          effectiveToBlank: null,
          organisationName: 'Collins, Kuvalis and Langworth',
        },
      ],
      otherTradingName: [
        {
          effectiveFrom: 'Tue Feb 09 2021',
          effectiveTo: null,
          effectiveToBlank: null,
          organisationName: 'Batz Group',
        },
        {
          effectiveFrom: 'Thu May 16 2019',
          effectiveTo: 'Thu Mar 19 2020',
          effectiveToBlank: null,
          organisationName: 'Bode - Upton',
        },
        {
          effectiveFrom: 'Tue Oct 01 2019',
          effectiveTo: 'Fri Dec 22 2023',
          effectiveToBlank: null,
          organisationName: 'Zieme - Stracke',
        },
        {
          effectiveFrom: 'Sat Jun 24 2023',
          effectiveTo: 'Tue Oct 05 2021',
          effectiveToBlank: null,
          organisationName: 'Upton Inc',
        },
        {
          effectiveFrom: 'Tue Oct 27 2015',
          effectiveTo: 'Sat Jul 28 2018',
          effectiveToBlank: null,
          organisationName: 'Kunde - Rogahn',
        },
      ],
      mainBusinessPhysicalAddress: [
        {
          effectiveFrom: 'Tue Feb 28 2017',
          effectiveTo: 'Sun Aug 20 2023',
          stateCode: 'Tasmania',
          postcode: '1899',
        },
        {
          effectiveFrom: 'Sun Jul 30 2017',
          effectiveTo: 'Mon Feb 11 2019',
          stateCode: 'Northern Territory',
          postcode: '1493',
        },
      ],
      mainPostalPhysicalAddress: {
        addressLine1: '690 Monserrat Underpass',
        addressLine2: '72850 Anabel Ranch',
        suburb: 'Kuhlmanmouth',
        countryName: 'Australia',
        stateCode: 'Western Australia',
        postcode: '1310349238207318',
      },
      businessName: [
        {
          effectiveFrom: 'Fri Dec 09 2022',
          effectiveTo: null,
          effectiveToBlank: null,
          organisationName: 'Konopelski, Bergnaum and Lockman',
        },
        {
          effectiveFrom: 'Fri Apr 03 2020',
          effectiveTo: 'Mon Apr 19 2021',
          effectiveToBlank: null,
          organisationName: 'Stamm LLC',
        },
      ],
      ACNCRegistration: [
        {
          status: 'Active',
          effectiveFrom: 'Tue Mar 17 2015',
          effectiveTo: 'Sat Jul 24 2021',
        },
        {
          status: 'Active',
          effectiveFrom: 'Fri Aug 24 2018',
          effectiveTo: null,
        },
        {
          status: 'Active',
          effectiveFrom: 'Mon Jun 29 2015',
          effectiveTo: null,
        },
        {
          status: 'Active',
          effectiveFrom: 'Tue Feb 12 2019',
          effectiveTo: null,
        },
        {
          status: 'Active',
          effectiveFrom: 'Tue Apr 06 2021',
          effectiveTo: 'Mon Apr 23 2018',
        },
      ],
    };
    expect(getAbnHistoricalEntityTable(AbnBusinessDetails, AbnBusinessDetailsHistorical)).toEqual([
      {
        headerText: 'Entity Name',
        data: [
          {
            value: 'Thiel - Langworth',
            startDate: '23 Feb 2021',
            endDate: '27 Sep 2021',
          },
          {
            value: 'Schmitt, Pouros and Baumbach',
            startDate: '20 Sep 2019',
            endDate: '03 Apr 2023',
          },
        ],
      },
      {
        headerText: 'ABN Status',
        data: [
          {
            value: 'Active',
            startDate: '01 Jan 2015',
            endDate: '07 Feb 2022',
          },
          {
            value: 'Active',
            startDate: '18 Oct 2020',
            endDate: '04 May 2018',
          },
        ],
      },
      {
        headerText: 'GST Status',
        data: [
          {
            value: 'Registered',
            startDate: '06 May 2019',
            endDate: '07 Mar 2024',
          },
          {
            value: 'Registered',
            startDate: '27 Nov 2016',
            endDate: '19 Sep 2019',
          },
        ],
      },
      {
        headerText: 'Main Business Location',
        data: [
          {
            value: 'Tasmania 1899',
            startDate: '28 Feb 2017',
            endDate: '20 Aug 2023',
          },
          {
            value: 'Northern Territory 1493',
            startDate: '30 Jul 2017',
            endDate: '11 Feb 2019',
          },
        ],
      },
      {
        headerText: 'Business Name(s)',
        data: [
          {
            value: 'Konopelski, Bergnaum and Lockman',
            startDate: '09 Dec 2022',
            endDate: '(current)',
          },
          {
            value: 'Stamm LLC',
            startDate: '03 Apr 2020',
            endDate: '19 Apr 2021',
          },
        ],
      },
    ]);
  });
});
