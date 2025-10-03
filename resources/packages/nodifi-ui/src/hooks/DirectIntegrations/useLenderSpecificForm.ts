import { TypeOfEnablementDirectIntegrationsEnumsLenderSpecificForm } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { useParams } from 'react-router-dom';
import { useGetLenderSpecificData } from './useGetLenderSpecificData';

export const useLenderSpecificForm = <TForm extends TypeOfEnablementDirectIntegrationsEnumsLenderSpecificForm>(
  form: TForm
) => {
  const { application } = useParams();

  const { data, ...rest } = useGetLenderSpecificData(application);

  // This type guard handles narrowing the union type returned by the lender-specific
  // data endpoint. We discriminate the union type based on the `form` property
  // of the data returned from this endpoint.
  const isValidData = useCallback(
    (
      data?: App.Enablement.DirectIntegrations.Data.Responses.LenderSpecificData['data']
    ): data is App.Enablement.DirectIntegrations.Data.Responses.LenderSpecificData['data'] & { form: TForm } => {
      return data?.form === form;
    },
    [form]
  );

  const lenderSpecificData = useMemo(() => (isValidData(data?.data) ? data.data : undefined), [data, isValidData]);

  return {
    data: lenderSpecificData,
    ...rest,
  };
};
