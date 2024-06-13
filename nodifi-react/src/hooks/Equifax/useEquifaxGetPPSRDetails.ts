import { useHttpClientContext } from '@/providers';
import { EquifaxPPSRSearchSchemaType } from '@/schemas';
import { PpsrAttachmentsType } from '@/types';
import { EquifaxEnumsStatus } from '@/types/enums';
import { useQuery } from '@tanstack/react-query';

type PPSRDetailsResponse = App.Equifax.Data.EquifaxReportData & {
  success: App.Equifax.Ppsr.Data.Responses.PpsrDetailData & {
    ppsrAttachments: PpsrAttachmentsType[];
    restrictionDetail: string;
  };
  formRequest: EquifaxPPSRSearchSchemaType;
};

export const useEquifaxGetPPSRDetails = (id?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<PPSRDetailsResponse>({
    queryKey: ['useEquifaxGetPPSRDetails', id],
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
