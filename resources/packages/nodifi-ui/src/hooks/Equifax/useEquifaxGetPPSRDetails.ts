import { clientApi } from '@nodifi/client-api';
import { EquifaxEnumsStatus } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { EquifaxPPSRSearchSchemaType } from '../../schemas';
import { PpsrAttachmentsType } from '../../types';

export type PPSRDetailsResponse = App.Equifax.Data.EquifaxReportData & {
  success: App.Equifax.Ppsr.Data.Responses.PpsrDetailData & {
    ppsrAttachments: PpsrAttachmentsType[];
  };
  formRequest: EquifaxPPSRSearchSchemaType;
};

export const useEquifaxGetPPSRDetails = (id?: string) => {
  return useQuery<PPSRDetailsResponse>({
    queryKey: ['equifax', id, 'ppsr-details'],
    queryFn: () => clientApi.get(`equifax/${id}`),
    enabled: !!id,
    refetchInterval: (query) => {
      const data = query.state.data;
      if (data && (data.status === EquifaxEnumsStatus.Complete || data.status === EquifaxEnumsStatus.Failed)) {
        return false;
      } else {
        return 20000;
      }
    },
  });
};
