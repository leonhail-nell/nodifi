import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { StatementOfPositionFormSchemaType } from '../../schemas';
import { ValidationErrorResponse } from '../../types';

type StatementOfPositionPrefillPersonAssetsLiabilitiesRequest = {
  application: string;
  selectedParty: App.Calculators.Data.PartyData;
  input: StatementOfPositionFormSchemaType;
};

export const useStatementOfPositionPrefillPersonAssetsLiabilities = () => {
  return useMutation<
    App.Calculators.StatementsOfPosition.Data.Input,
    AxiosError<ValidationErrorResponse>,
    StatementOfPositionPrefillPersonAssetsLiabilitiesRequest
  >({
    mutationFn: ({ application, selectedParty, input }: StatementOfPositionPrefillPersonAssetsLiabilitiesRequest) =>
      clientApi.patch(
        `applications/${application}/forms/feasibility/statement-of-position/people/${selectedParty.id}/prefill-input`,
        input
      ),
  });
};
