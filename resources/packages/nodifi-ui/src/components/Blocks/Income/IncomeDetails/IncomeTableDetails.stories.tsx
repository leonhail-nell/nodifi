import { IncomeTableDetails } from '@/components';
import { NodifiEnumKindsIncome, NodifiEnumValuesIncomeSituation } from '@/types/enums';
import { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Blocks/Income/Income Table Details',
  component: IncomeTableDetails,
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=5410-98256&m=dev',
    },
  },
  argTypes: {
    situation: {
      options: [NodifiEnumValuesIncomeSituation.Current, NodifiEnumValuesIncomeSituation.Previous],
      control: {
        type: 'select',
      },
    },
    kind: {
      options: Object.values(NodifiEnumKindsIncome),
      control: {
        type: 'select',
        labels: {
          ['12-1']: 'Income',
          ['12-2']: 'Centrelink',
          ['12-3']: 'AgePension',
          ['12-4']: 'CarerAllowance',
          ['12-5']: 'ChildCareBenefit',
          ['12-6']: 'DefenceServicePension',
          ['12-7']: 'DisabilitySupportPension',
          ['12-8']: 'FamilyAllowance',
          ['12-9']: 'FamilyTaxBenefit',
          ['12-10']: 'Newstart',
          ['12-11']: 'OtherBenefits',
          ['12-12']: 'ParentingPayments',
          ['12-13']: 'WidowsAllowance',
          ['12-14']: 'YouthAllowance',
          ['12-15']: 'ChildSupport',
          ['12-16']: 'CompanyDirector',
          ['12-17']: 'InvestmentIncome',
          ['12-18']: 'Dividends',
          ['12-19']: 'OtherInvestment',
          ['12-20']: 'PrivatePension',
          ['12-21']: 'RentalIncome',
          ['12-22']: 'Superannuation',
          ['12-23']: 'NoIncome',
          ['12-26']: 'OtherIncome',
          ['12-25']: 'IncomeProtectionPayment',
          ['12-27']: 'WorkersCompensation',
          ['12-28']: 'PAYGEmployment',
          ['12-29']: 'SelfEmployed',
          ['12-30']: 'BusinessIncome',
        },
      },
    },
  },
  tags: ['autodocs'],
} satisfies Meta<typeof IncomeTableDetails>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default = {
  args: {
    kind: NodifiEnumKindsIncome.AgePension,
    situation: NodifiEnumValuesIncomeSituation.Current,
    row: {
      id: '',
      kind: {
        id: '',
        name: 'Kind',
      },
      period: 'Fortnightly',
      monthlyAmount: {
        value: '1000',
        currency: '$1,000.00',
      },
      isOnProbation: false,
      isGstRegistered: false,
      duration: '',
      amount: {
        value: '1000',
        currency: '$1,000.00',
      },
      situation: 'Current',
      revenue: {
        value: '1000',
        currency: '$1,000.00',
      },
      depreciation: {
        value: '1000',
        currency: '$1,000.00',
      },
      annualProfitBeforeTax: {
        value: '1000',
        currency: '$1,000.00',
      },
      startDate: 'START-DATE-UNSET',
      endDate: 'END-DATE-UNSET',
      noIncomeReason: 'Prison',
      employmentStatus: 'Full-Time',
      jobTitle: 'title',
      businessName: 'businessName',
      employerName: 'employerName',
      abn: '',
      address: {
        id: '',
        country: 'Australia',
        addressLine1: '12 Walker Avenue',
        addressLine2: 'Lightsview, South Australia, 5000',
        streetNumber: '12',
        streetName: 'Walker',
        streetType: 'Avenue',
        suburb: 'Lightsview',
        state: 'South Australia',
        postcode: '5000',
        fullAddress: '12 Walker Avenue, Lightsview, South Australia, 5000',
      },
      gstRegisteredDate: '01/01/2020',
      natureOfBusiness: 'nature of business',
      contactPersonName: '',
      contactPersonLandline: '',
      contactPersonMobile: '',
      grossAnnualIncome: {
        value: '1000',
        currency: '$1,000.00',
      },
      netMonthlyOvertimePay: {
        value: '1000',
        currency: '$1,000.00',
      },
      netMonthlyBonuses: {
        value: '1000',
        currency: '$1,000.00',
      },
      netMonthlyComission: {
        value: '1000',
        currency: '$1,000.00',
      },
      netMonthlyWorkAllowance: {
        value: '1000',
        currency: '$1,000.00',
      },
      additionalComments: '',
      otherBenefitDescritpion: '',
      incomeVerificationMethod: null,
      reportingPeriod: null,
    },
  },
} satisfies Story;
