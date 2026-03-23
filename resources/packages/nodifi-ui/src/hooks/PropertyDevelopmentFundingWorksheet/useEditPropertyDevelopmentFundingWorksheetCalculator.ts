import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { mapWithIndexAndFilterInvalidRows } from './usePropertyDevelopmentFundingWorksheet';
import { PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType } from './usePropertyDevelopmentFundingWorksheetForm';

export const useEditPropertyDevelopmentFundingWorksheetCalculator = () => {
  return useMutation({
    mutationFn: ({
      application,
      calculator,
      data,
    }: {
      application?: string;
      calculator: string;
      data?: PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType;
    }) =>
      clientApi.patch(`applications/${application}/forms/calculators/${calculator}`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data?.input?.selectedBusiness] : [],
        input: {
          ...data?.input,
          properties: [...mapWithIndexAndFilterInvalidRows(data?.input?.properties)],
        },
      }),
  });
};
