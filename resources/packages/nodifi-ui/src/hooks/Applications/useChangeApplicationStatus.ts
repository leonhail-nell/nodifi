import { clientApi } from '@nodifi/client-api';
import { toIsoDate } from '@nodifi/utils';
import { useMutation } from '@tanstack/react-query';
import { ChangeApplicationStatusSchemaType } from '../../schemas';

interface useChangeApplicationStatusRequest {
  application?: string;
  data: ChangeApplicationStatusSchemaType;
}

export const useChangeApplicationStatus = () => {
  return useMutation({
    mutationFn: ({ application, data }: useChangeApplicationStatusRequest) =>
      clientApi.patch(`applications/${application}/enablement/change-stage-and-status`, {
        ...data,
        submittedDate: toIsoDate(data.submittedDate),
        approvedDate: toIsoDate(data.approvedDate),
        settlementDate: toIsoDate(data.settlementDate),
        closedDate: toIsoDate(data.closedDate),
        closedReason: data.closedReason,
      }),
  });
};
