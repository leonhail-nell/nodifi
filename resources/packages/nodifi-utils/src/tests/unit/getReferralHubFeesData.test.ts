import { describe, expect, it } from 'vitest';
import { getReferralHubFeesData } from '../../getReferralHubFeesData';

const ReferralHubData: App.ReferralHubs.Data.ReferralHubData = {
  id: '217420269577572352',
  name: 'LMG Asset Finance',
  logoPath: '/assets/img/no-image.png',
  loanTypes: ['Consumer Asset', 'Commercial Asset', 'Business Funding', 'Personal Loan'],
  description:
    'Rerum rerum ut laborum non nihil nihil adipisci. Commodi iusto et impedit et quia harum. Eaque facere sed voluptatibus et iste iure laborum. Sit vel ea nam occaecati accusamus sint eaque.',
  available: true,
  openForNewAgreements: true,
  supportsCoPilot: false,
  createdAt: '2024-08-22',
  fees: [
    {
      loanType: 'Personal Loan',
      feeType: 'flat-fee',
      description: '$220 to $330',
      fees: [
        {
          minimumNaf: {
            value: '0.00',
            currency: '$0.00',
          },
          feePaid: {
            value: '220.00',
            currency: '$220.00',
          },
          maximumNaf: {
            value: '24000.00',
            currency: '$24,000.00',
          },
        },
        {
          minimumNaf: {
            value: '24001.00',
            currency: '$24,001.00',
          },
          feePaid: {
            value: '330.00',
            currency: '$330.00',
          },
          maximumNaf: null,
        },
      ],
      additionalFees: [],
    },
    {
      loanType: 'Consumer Asset',
      feeType: 'flat-fee',
      description: '$220 to $630',
      fees: [
        {
          minimumNaf: {
            value: '0.00',
            currency: '$0.00',
          },
          feePaid: {
            value: '220.00',
            currency: '$220.00',
          },
          maximumNaf: {
            value: '24000.00',
            currency: '$24,000.00',
          },
        },
        {
          minimumNaf: {
            value: '24001.00',
            currency: '$24,001.00',
          },
          feePaid: {
            value: '330.00',
            currency: '$330.00',
          },
          maximumNaf: {
            value: '49000.00',
            currency: '$49,000.00',
          },
        },
        {
          minimumNaf: {
            value: '49001.00',
            currency: '$49,001.00',
          },
          feePaid: {
            value: '440.00',
            currency: '$440.00',
          },
          maximumNaf: {
            value: '99000.00',
            currency: '$99,000.00',
          },
        },
        {
          minimumNaf: {
            value: '99001.00',
            currency: '$99,001.00',
          },
          feePaid: {
            value: '550.00',
            currency: '$550.00',
          },
          maximumNaf: {
            value: '100000.00',
            currency: '$100,000.00',
          },
        },
        {
          minimumNaf: {
            value: '100001.00',
            currency: '$100,001.00',
          },
          feePaid: {
            value: '630.00',
            currency: '$630.00',
          },
          maximumNaf: null,
        },
      ],
      additionalFees: [],
    },
    {
      loanType: 'Commercial Asset',
      feeType: 'flat-fee',
      description: '$220 to $550',
      fees: [
        {
          minimumNaf: {
            value: '0.00',
            currency: '$0.00',
          },
          feePaid: {
            value: '220.00',
            currency: '$220.00',
          },
          maximumNaf: {
            value: '24000.00',
            currency: '$24,000.00',
          },
        },
        {
          minimumNaf: {
            value: '24001.00',
            currency: '$24,001.00',
          },
          feePaid: {
            value: '330.00',
            currency: '$330.00',
          },
          maximumNaf: {
            value: '49000.00',
            currency: '$49,000.00',
          },
        },
        {
          minimumNaf: {
            value: '49001.00',
            currency: '$49,001.00',
          },
          feePaid: {
            value: '440.00',
            currency: '$440.00',
          },
          maximumNaf: {
            value: '99000.00',
            currency: '$99,000.00',
          },
        },
        {
          minimumNaf: {
            value: '99001.00',
            currency: '$99,001.00',
          },
          feePaid: {
            value: '550.00',
            currency: '$550.00',
          },
          maximumNaf: null,
        },
      ],
      additionalFees: [],
    },
    {
      loanType: 'Business Funding',
      feeType: 'percentage',
      description: '2.0% up to $1,000',
      fees: [
        {
          amount: 2,
          maximum: {
            value: '1000.00',
            currency: '$1,000.00',
          },
        },
      ],
      additionalFees: [],
    },
  ],
  email: null,
  phone: null,
  priority: null,
};

describe('getReferralHubFeesData function', () => {
  it('should get referral hub fees', () => {
    expect(getReferralHubFeesData(ReferralHubData)).toEqual([
      {
        feeType: 'flat-fee',
        flatFee: [
          {
            feePaid: '220.00',
            maximumNaf: '24000.00',
            minimumNaf: '0.00',
          },
          {
            feePaid: '330.00',
            maximumNaf: null,
            minimumNaf: '24001.00',
          },
        ],
        loanType: 'Personal Loan',
        percentageFee: [],
      },
      {
        feeType: 'flat-fee',
        flatFee: [
          {
            feePaid: '220.00',
            maximumNaf: '24000.00',
            minimumNaf: '0.00',
          },
          {
            feePaid: '330.00',
            maximumNaf: '49000.00',
            minimumNaf: '24001.00',
          },
          {
            feePaid: '440.00',
            maximumNaf: '99000.00',
            minimumNaf: '49001.00',
          },
          {
            feePaid: '550.00',
            maximumNaf: '100000.00',
            minimumNaf: '99001.00',
          },
          {
            feePaid: '630.00',
            maximumNaf: null,
            minimumNaf: '100001.00',
          },
        ],
        loanType: 'Consumer Asset',
        percentageFee: [],
      },
      {
        feeType: 'flat-fee',
        flatFee: [
          {
            feePaid: '220.00',
            maximumNaf: '24000.00',
            minimumNaf: '0.00',
          },
          {
            feePaid: '330.00',
            maximumNaf: '49000.00',
            minimumNaf: '24001.00',
          },
          {
            feePaid: '440.00',
            maximumNaf: '99000.00',
            minimumNaf: '49001.00',
          },
          {
            feePaid: '550.00',
            maximumNaf: null,
            minimumNaf: '99001.00',
          },
        ],
        loanType: 'Commercial Asset',
        percentageFee: [],
      },
      {
        feeType: 'percentage',
        flatFee: [],
        loanType: 'Business Funding',
        percentageFee: [
          {
            amount: '2',
            maximum: '1000.00',
          },
        ],
      },
    ]);
  });
});
