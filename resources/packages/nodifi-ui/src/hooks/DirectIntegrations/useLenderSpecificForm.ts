import { TypeOfEnablementDirectIntegrationsEnumsLenderSpecificForm } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { useParams } from 'react-router-dom';
import { useLenderSpecificFormProviderContext } from '../../providers/LenderSpecificFormProvider';
import { useGetLenderSpecificData } from './useGetLenderSpecificData';

export const useLenderSpecificForm = <TForm extends TypeOfEnablementDirectIntegrationsEnumsLenderSpecificForm>(
  form: TForm
) => {
  const { displayValidation } = useLenderSpecificFormProviderContext();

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

  const getValidation = useCallback(
    (name: string, id?: string) => {
      if (!displayValidation) return;

      return data?.validation.find((v) => v.name === name && (id === undefined || v.id === id))?.message;
    },
    [data, displayValidation]
  );

  return {
    getValidation,
    data: lenderSpecificData,
    ...rest,
  };
};
