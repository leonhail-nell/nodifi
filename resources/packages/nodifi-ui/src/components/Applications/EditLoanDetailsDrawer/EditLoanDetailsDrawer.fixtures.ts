export const CommercialAssetLoanDetails = {
  id: '200772457686405120',
  isApplicationClosed: false,
  isUnsecured: false,
  lenderDetailsData: {
    lender: {
      id: 8,
      name: 'Metro Finance/Metro CF Pty Ltd',
      slug: 'metro',
      businessName: 'Metro Finance',
      address: {
        streetNumber: 'Level 14, 60',
        streetName: 'Castlereagh',
        streetType: 'Street',
        suburb: 'Sydney',
        state: 'New South Wales',
        postcode: '2000',
        country: 'Australia',
        full: 'Level 14, 60 Castlereagh Street, Sydney, New South Wales, Australia, 2000',
      },
    },
    requiredAmount: {
      value: '0.00',
      currency: '$0.00',
    },
    totalAmountFinanced: {
      value: '42446.00',
      currency: '$42,446.00',
    },
    monthlyRepayment: {
      value: '2323.00',
      currency: '$2,323.00',
    },
    otherLenderName: 'New Lender',
    loanReference: 'New One',
    financeForBusinessPurpose: true,
    loanProduct: 'Unknown',
    loanType: 'Commercial Asset',
    loanTerm: '84',
    personalLoanReason: null,
    balloon: {
      value: '2323.00',
      currency: '$2,323.00',
    },
    loanRate: 5.23,
    baseRate: 13.34,
    brokerageIncGst: {
      value: '11.00',
      currency: '$11.00',
    },
    brokerageFinanced: {
      value: '2323.00',
      currency: '$2,323.00',
    },
    paymentFrequency: 'Fortnightly',
    paymentTerms: 'In Advance',
    monthlyAccountKeepingFee: {
      value: '11.00',
      currency: '$11.00',
    },
    totalCommission: {
      value: '11.00',
      currency: '$11.00',
    },
    lenderNotes:
      '<h3 style="margin: 14px 0; font-size: 1.71rem;,font-weight: 600;"><strong>My Cool Notes!!!<br></strong></h3><p style="margin: 14px 0;"><u><br>No way JOSE</u></p>',
  },
  fundingInsuranceData: {
    establishmentFee: {
      value: '112.00',
      currency: '$112.00',
    },
    establishmentFeeFinanced: false,
    ppsrFee: {
      value: '23234.00',
      currency: '$23,234.00',
    },
    ppsrFeeFinanced: false,
    riskFee: {
      value: '33231.00',
      currency: '$33,231.00',
    },
    riskFeeFinanced: false,
    originationFee: {
      value: '2323.00',
      currency: '$2,323.00',
    },
    originationFeeFinanced: false,
    otherBankFees: {
      value: '42423.00',
      currency: '$42,423.00',
    },
    otherBankFeesFinanced: true,
    lenderRebate: {
      value: '12134.00',
      currency: '$12,134.00',
    },
    totalBankFees: {
      value: '99000.00',
      currency: '$99,000.00',
    },
    totalFinancedFees: {
      value: '42423.00',
      currency: '$42,423.00',
    },
    totalUpfrontFees: {
      value: '58900.00',
      currency: '$58,900.00',
    },
    nafBeforeInsurance: {
      value: '0.00',
      currency: '$0.00',
    },
  },
  payoutData: {
    payoutQuote: {
      value: '24423.00',
      currency: '$24,423.00',
    },
    actualPayoutAmount: {
      value: '242432.00',
      currency: '$242,432.00',
    },
    payoutExpiry: '2024-09-27',
  },
  fundingRequirementsData: {
    saleType: 'Sale & Buyback',
    purchasePrice: {
      value: '2323.00',
      currency: '$2,323.00',
    },
    deposit: {
      value: '0.00',
      currency: '$0.00',
    },
    tradeInAmount: {
      value: '0.00',
      currency: '$0.00',
    },
    payoutAmount: {
      value: '0.00',
      currency: '$0.00',
    },
    requiredLoanAmount: {
      value: '23.00',
      currency: '$23.00',
    },
  },
} as const;
