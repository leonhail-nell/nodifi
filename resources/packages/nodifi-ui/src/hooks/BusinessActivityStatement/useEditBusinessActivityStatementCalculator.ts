import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { BusinessActivityStatementCalculatorFormSchemaType } from '../useBusinessActivityStatementForm';

export const useEditBusinessActivityStatementCalculator = () => {
  return useMutation({
    mutationFn: ({
      application,
      calculator,
      data,
    }: {
      application?: string;
      calculator: string;
      data?: BusinessActivityStatementCalculatorFormSchemaType;
    }) =>
      clientApi.patch(`applications/${application}/forms/calculators/${calculator}`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data?.input?.selectedBusiness] : [],
      }),
  });
};
