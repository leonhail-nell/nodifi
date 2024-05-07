export const equifaxReports = {
  data: [
    {
      id: '902386572391628800',
      fullName: 'Matthew Hunt',
      reportType: 'Apply',
      description: 'Matthew Hunt - 12" 4 Hunstman ALLY, Pyrmont, NSW, AU, 2011',
      status: 'Complete',
      equifaxId: '240409-D4BA6-3E004',
      links: {
        pdf: '/tenancy/assets/equifax/apply/240409-D4BA6-3E004.pdf',
      },
      createdAt: '2024-04-09T02:42:04+00:00',
      success: null,
      failure: null,
    },
    {
      id: '902377194340630528',
      fullName: 'Matthew Hunt',
      reportType: 'Apply',
      description: 'Matthew Hunt - Hunstman, Pyrmont, NSW, AU',
      status: 'Failed',
      equifaxId: null,
      links: {
        pdf: null,
      },
      createdAt: '2024-04-09T02:04:48+00:00',
      success: null,
      failure: {
        title: 'Unsupported Scorecard',
        message:
          'The Commercial only report is not available for Access Seekers. Please select the option to include consumer information in the report.',
        code: 400,
      },
    },
    {
      id: '902367600590766080',
      fullName: 'test test',
      reportType: 'Apply',
      description: 'test test - test, test, ACT, AU',
      status: 'Failed',
      equifaxId: null,
      links: {
        pdf: null,
      },
      createdAt: '2024-04-09T01:26:41+00:00',
      success: null,
      failure: {
        title: 'No Report Returned',
        message: 'NO EXISTING FILE FOUND FOR THE SUBJECT OF YOUR ENQUIRY',
        code: 404,
      },
    },
    {
      id: '901988289609031680',
      fullName: 'testdfff test',
      reportType: 'Apply',
      description: 'testdfff test - test, test, NT, AU',
      status: 'Failed',
      equifaxId: null,
      links: {
        pdf: null,
      },
      createdAt: '2024-04-08T00:19:26+00:00',
      success: null,
      failure: {
        title: 'No Report Returned',
        message: 'NO EXISTING FILE FOUND FOR THE SUBJECT OF YOUR ENQUIRY',
        code: 404,
      },
    },
    {
      id: '901986292318449664',
      fullName: 'test test',
      reportType: 'Score Seeker',
      description: 'test test - test, test, NSW, AU',
      status: 'Failed',
      equifaxId: null,
      links: {
        pdf: null,
      },
      createdAt: '2024-04-08T00:11:30+00:00',
      success: null,
      failure: {
        title: 'Unsupported Scorecard',
        message:
          "The requested scorecard-id: 'EA_2.0_XY_NR_SCSK' is not compatible with the category, the user's permission-type-code and product-data-level-code combination. Please review your request and try again.",
        code: 400,
      },
    },
    {
      id: '900205710377127936',
      fullName: 'test test',
      reportType: 'Apply',
      description: 'test test - test, test, NSW, AU',
      status: 'Complete',
      equifaxId: '240403-8F5A9-4746A',
      links: {
        pdf: '/tenancy/assets/equifax/apply/240403-8F5A9-4746A.pdf',
      },
      createdAt: '2024-04-03T02:16:06+00:00',
      success: null,
      failure: null,
    },
    {
      id: '900202526587129856',
      fullName: 'test test',
      reportType: 'Apply',
      description: 'test test - test, test, NT, AU',
      status: 'Pending',
      equifaxId: null,
      links: {
        pdf: null,
      },
      createdAt: '2024-04-03T02:03:27+00:00',
      success: null,
      failure: null,
    },
    {
      id: '900202210170048512',
      fullName: 'test test',
      reportType: 'Apply',
      description: 'test test - test, test, NSW, AU',
      status: 'Complete',
      equifaxId: '240403-7B69C-1D7A4',
      links: {
        pdf: '/tenancy/assets/equifax/apply/240403-7B69C-1D7A4.pdf',
      },
      createdAt: '2024-04-03T02:02:11+00:00',
      success: null,
      failure: null,
    },
  ],
  links: [
    {
      url: null,
      label: '&laquo; Previous',
      active: false,
    },
    {
      url: '/api/v2/equifax?page=1',
      label: '1',
      active: true,
    },
    {
      url: '/api/v2/equifax?page=2',
      label: '2',
      active: false,
    },
    {
      url: '/api/v2/equifax?page=2',
      label: 'Next &raquo;',
      active: false,
    },
  ],
  meta: {
    current_page: 1,
    first_page_url: '/api/v2/equifax?page=1',
    from: 1,
    last_page: 1,
    last_page_url: '/api/v2/equifax?page=2',
    next_page_url: '/api/v2/equifax?page=2',
    path: '/api/v2/equifax',
    per_page: 20,
    prev_page_url: null,
    to: 8,
    total: 8,
  },
};

export const equifaxProducts = [
  {
    title: 'Score Seeker',
    description: 'Small summary report that only returns credit scores.',
    price: {
      value: '2.37',
      currency: '$2.37',
    },
  },
  {
    title: 'Equifax Apply',
    description: 'In depth report of an individuals credit history.',
    price: {
      value: '7.95',
      currency: '$7.95',
    },
  },
  {
    title: 'Equifax Commercial Apply',
    description: 'In depth credit report optimised for commercial customers.',
    price: {
      value: '14.99',
      currency: '$14.99',
    },
  },
  {
    title: 'Company File (Current)',
    description: 'Retrieve detailed company details to understand a company you are working with.',
    price: {
      value: '21.99',
      currency: '$21.99',
    },
  },
  {
    title: 'Company File (Comprehensive)',
    description: "Company File (Current) plus previous places of business and previous key people's details.",
    price: {
      value: '33.99',
      currency: '$33.99',
    },
  },
  {
    title: 'PPSR Search',
    description: 'Retrieve information from the Personal Property Securities Register.',
    price: {
      value: '9.99',
      currency: '$9.99',
    },
  },
];
