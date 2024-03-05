import { StatementOfPositionFormSchemaType } from '@/components';
import currency from 'currency.js';

export const parseStatementOfPosition = (data?: StatementOfPositionFormSchemaType) => {
  if (!data) return null;

  return {
    ...data,
    assets: [
      ...data.assets.cashInBank.map((item) => ({
        category: item.category,
        description: item.description,
        amount: currency(item.amount).value,
      })),
      ...data.assets.property.map((item) => ({
        category: item.category,
        description: item.description,
        amount: currency(item.amount).value,
      })),
      ...data.assets.investmentsAndSuperannuation.map((item) => ({
        category: item.category,
        description: item.description,
        amount: currency(item.amount).value,
      })),
      ...data.assets.vehiclesAndEquipment.map((item) => ({
        category: item.category,
        description: item.description,
        amount: currency(item.amount).value,
      })),
      ...data.assets.businessInvestments.map((item) => ({
        category: item.category,
        description: item.description,
        amount: currency(item.amount).value,
      })),
      ...data.assets.otherAssets.map((item) => ({
        category: item.category,
        description: item.description,
        amount: currency(item.amount).value,
      })),
    ].filter((item) => item.amount && item.description),
    liabilities: [
      ...data.liabilities.creditCardsAndOverdrafts.map((item) => ({
        category: item.category,
        description: item.description,
        amount: currency(item.amount).value,
      })),
      ...data.liabilities.mortgages.map((item) => ({
        category: item.category,
        description: item.description,
        amount: currency(item.amount).value,
      })),
      ...data.liabilities.investmentAndMarginLoans.map((item) => ({
        category: item.category,
        description: item.description,
        amount: currency(item.amount).value,
      })),
      ...data.liabilities.vehicleAndEquipmentLoans.map((item) => ({
        category: item.category,
        description: item.description,
        amount: currency(item.amount).value,
      })),
      ...data.liabilities.businessLoans.map((item) => ({
        category: item.category,
        description: item.description,
        amount: currency(item.amount).value,
      })),
      ...data.liabilities.otherLoans.map((item) => ({
        category: item.category,
        description: item.description,
        amount: currency(item.amount).value,
      })),
    ].filter((item) => item.amount && item.description),
  };
};
