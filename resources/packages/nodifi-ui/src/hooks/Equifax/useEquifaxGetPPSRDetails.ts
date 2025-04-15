import { EquifaxEnumsStatus } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { EquifaxPPSRSearchSchemaType } from '../../schemas';
import { PpsrAttachmentsType } from '../../types';

type PPSRDetailsResponse = App.Equifax.Data.EquifaxReportData & {
  success: App.Equifax.Ppsr.Data.Responses.PpsrDetailData & {
    ppsrAttachments: PpsrAttachmentsType[];
  };
  formRequest: EquifaxPPSRSearchSchemaType;
};

export const useEquifaxGetPPSRDetails = (id?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<PPSRDetailsResponse>({
    queryKey: ['equifax', id, 'ppsr-details'],
    queryFn: () => client.get(`equifax/${id}`),
    enabled: !!id,
    refetchInterval: (data) => {
      if (data && (data.status === EquifaxEnumsStatus.Complete || data.status === EquifaxEnumsStatus.Failed)) {
        return false;
      } else {
        return 20000;
      }
    },
  });
};
