import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { BaseCalculatorInput } from '../../types';
import { PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType } from './usePropertyDevelopmentFundingWorksheetForm';

export const transformPropertyDevelopmentFundingWorksheetCalculator = (
  data: App.Calculators.Data.CalculatorData & {
    input: BaseCalculatorInput & App.Calculators.PropertyDevelopmentFundingWorksheets.Data.Input;
  }
): PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType => {
  return {
    type: CalculatorsEnumsCalculatorType.PropertyDevelopmentFundingWorksheet,
    parties: data.parties || [],
    input: {
      ...data.input,
      selectedBusiness: data.parties?.at(0) || undefined,
      calculatorName: data.input.calculatorName || '',
      address: data.input.address || '',
      description: data.input.description || '',
      sellingPercentage: String(data.input.sellingPercentage) || '',
      totalPresales: data.input.totalPresales?.currency || '',
      properties: data.input.properties
        ? data.input.properties.map((property) => ({
            ...property,
            unitValue: property?.unitValue?.value ?? null,
          }))
        : [],
      developmentCosts: {
        ...data.input.developmentCosts,
        capitalisedInterest: {
          totalCost: data.input.developmentCosts?.capitalisedInterest.totalCost.value,
          contributions: data.input.developmentCosts?.capitalisedInterest.contributions.value,
        },
        gst: {
          totalCost: data.input.developmentCosts?.gst.totalCost.value,
          contributions: data.input.developmentCosts?.gst.contributions.value,
        },
        acquisition: {
          ...data.input.developmentCosts?.acquisition,
          acquisitionCosts: {
            totalCost: data.input.developmentCosts?.acquisition.acquisitionCosts.totalCost.value,
            contributions: data.input.developmentCosts?.acquisition.acquisitionCosts.contributions.value,
          },
          approvalCosts: {
            totalCost: data.input.developmentCosts?.acquisition.approvalCosts.totalCost.value,
            contributions: data.input.developmentCosts?.acquisition.approvalCosts.contributions.value,
          },
          landValuation: {
            totalCost: data.input.developmentCosts?.acquisition.landValuation.totalCost.value,
            contributions: data.input.developmentCosts?.acquisition.landValuation.contributions.value,
          },
          otherCosts: {
            totalCost: data.input.developmentCosts?.acquisition.otherCosts.totalCost.value,
            contributions: data.input.developmentCosts?.acquisition.otherCosts.contributions.value,
          },
        },
        development: {
          ...data.input.developmentCosts?.development,
          constructionCosts: {
            totalCost: data.input.developmentCosts?.development.constructionCosts.totalCost.value,
            contributions: data.input.developmentCosts?.development.constructionCosts.contributions.value,
          },
          contingency: {
            totalCost: data.input.developmentCosts?.development.contingency.totalCost.value,
            contributions: data.input.developmentCosts?.development.contingency.contributions.value,
          },
          councilFees: {
            totalCost: data.input.developmentCosts?.development.councilFees.totalCost.value,
            contributions: data.input.developmentCosts?.development.councilFees.contributions.value,
          },
          statutoryCosts: {
            totalCost: data.input.developmentCosts?.development.statutoryCosts.totalCost.value,
            contributions: data.input.developmentCosts?.development.statutoryCosts.contributions.value,
          },
          consultants: {
            totalCost: data.input.developmentCosts?.development.consultants.totalCost.value,
            contributions: data.input.developmentCosts?.development.consultants.contributions.value,
          },
          strataCosts: {
            totalCost: data.input.developmentCosts?.development.strataCosts.totalCost.value,
            contributions: data.input.developmentCosts?.development.strataCosts.contributions.value,
          },
          managementFees: {
            totalCost: data.input.developmentCosts?.development.managementFees.totalCost.value,
            contributions: data.input.developmentCosts?.development.managementFees.contributions.value,
          },
          marketing: {
            totalCost: data.input.developmentCosts?.development.marketing.totalCost.value,
            contributions: data.input.developmentCosts?.development.marketing.contributions.value,
          },
          sellingCosts: {
            totalCost: data.input.developmentCosts?.development.sellingCosts.totalCost.value,
            contributions: data.input.developmentCosts?.development.sellingCosts.contributions.value,
          },
          financingCosts: {
            totalCost: data.input.developmentCosts?.development.financingCosts.totalCost.value,
            contributions: data.input.developmentCosts?.development.financingCosts.contributions.value,
          },
          openSpaceFees: {
            totalCost: data.input.developmentCosts?.development.openSpaceFees.totalCost.value,
            contributions: data.input.developmentCosts?.development.openSpaceFees.contributions.value,
          },
        },
      },
    },
  };
};

export const useGetPropertyDevelopmentFundingWorksheetCalculator = (application?: string, calculator?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'calculators', calculator],
    queryFn: (): Promise<
      App.Calculators.Data.CalculatorData & {
        input: BaseCalculatorInput & App.Calculators.PropertyDevelopmentFundingWorksheets.Data.Input;
      }
    > => client.get(`applications/${application}/forms/calculators/${calculator}`),
    enabled: !!application && !!calculator,
    select: transformPropertyDevelopmentFundingWorksheetCalculator,
  });
};
