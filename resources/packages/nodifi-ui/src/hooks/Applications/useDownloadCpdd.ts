import { TypeOfEnumsReferralHubsReferralHubFeeType } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { useHttpClientContext } from '../../providers';
import { ValidationErrorResponse } from '../../types';
import { useDownload } from '../useDownload';

interface UseDownloadCpddRequest {
  application?: string;
  data: {
    meetsTargetMarketDetermination: boolean | null;
    whyCustomerDoesNotMeetTargetMarket?: string;
    payingReferralFees: boolean | null;
    referralPartnerName?: string;
    referralFeeMethod?: TypeOfEnumsReferralHubsReferralHubFeeType;
    referralFeeEstimate?: string;
    hasChangingCircumstances: boolean | null;
    changingCircumstancesDetails?: string;
  };
}

export const useDownloadCpdd = () => {
  const { client } = useHttpClientContext();
  const { download } = useDownload();

  return useMutation<Blob, AxiosError<ValidationErrorResponse>, UseDownloadCpddRequest>({
    mutationKey: ['useDownloadCpdd'],
    mutationFn: async ({ application, data }: UseDownloadCpddRequest) => {
      const response = await client.post<Blob>(`/applications/${application}/enablement/cpdd/generate-pdf`, data, {
        responseType: 'blob',
      });

      return response;
    },
    onSuccess: (data) => {
      download({
        data,
        filename: `cpdd-${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`,
      });
    },
  });
};
