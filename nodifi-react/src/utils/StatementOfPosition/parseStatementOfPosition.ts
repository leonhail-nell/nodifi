import { StatementOfPositionFormSchemaType } from '@/components';

export const parseStatementOfPosition = (data?: { input: StatementOfPositionFormSchemaType }) => {
  if (!data) return null;

  return {
    ...data.input,
    applicants: [
      {
        id: null,
        name: data.input.applicants[0]?.name || data.input.nameOfApplicant,
        applicantType: 'People',
      },
    ],
    assets: [
      ...data.input.assets.cashInBank.map((item) => ({
        category: item.category,
        description: item.description,
        amount: item.amount,
      })),
      ...data.input.assets.property.map((item) => ({
        category: item.category,
        description: item.description,
        amount: item.amount,
      })),
      ...data.input.assets.investmentsAndSuperannuation.map((item) => ({
        category: item.category,
        description: item.description,
        amount: item.amount,
      })),
      ...data.input.assets.vehiclesAndEquipment.map((item) => ({
        category: item.category,
        description: item.description,
        amount: item.amount,
      })),
      ...data.input.assets.businessInvestments.map((item) => ({
        category: item.category,
        description: item.description,
        amount: item.amount,
      })),
      ...data.input.assets.otherAssets.map((item) => ({
        category: item.category,
        description: item.description,
        amount: item.amount,
      })),
    ].filter((item) => item.amount && item.description),
    liabilities: [
      ...data.input.liabilities.creditCardsAndOverdrafts.map((item) => ({
        category: item.category,
        description: item.description,
        amount: item.amount,
      })),
      ...data.input.liabilities.mortgages.map((item) => ({
        category: item.category,
        description: item.description,
        amount: item.amount,
      })),
      ...data.input.liabilities.investmentAndMarginLoans.map((item) => ({
        category: item.category,
        description: item.description,
        amount: item.amount,
      })),
      ...data.input.liabilities.vehicleAndEquipmentLoans.map((item) => ({
        category: item.category,
        description: item.description,
        amount: item.amount,
      })),
      ...data.input.liabilities.businessLoans.map((item) => ({
        category: item.category,
        description: item.description,
        amount: item.amount,
      })),
      ...data.input.liabilities.otherLoans.map((item) => ({
        category: item.category,
        description: item.description,
        amount: item.amount,
      })),
    ].filter((item) => item.amount && item.description),
  };
};
