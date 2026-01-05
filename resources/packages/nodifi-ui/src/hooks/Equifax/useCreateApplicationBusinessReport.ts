import { clientApi } from '@nodifi/client-api';
import { TypeOfEquifaxEnumsProduct } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface CreateApplicationBusinessReportRequest {
  application?: string;
  businessId?: string;
  product: TypeOfEquifaxEnumsProduct;
  organisationName: string;
  acn: string;
  abn: string;
}

export const useCreateApplicationBusinessReport = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useCreateApplicationBusinessReport'],
    mutationFn: ({ application, ...data }: CreateApplicationBusinessReportRequest) => {
      return clientApi.post<App.Equifax.Data.DTO.BusinessReportData, CreateApplicationBusinessReportRequest>(
        `equifax/${application}/reports/business`,
        data
      );
    },
    onSuccess: (response, request) => {
      queryClient.invalidateQueries({ queryKey: ['equifax', request.application, 'reports'] });
    },
  });
};
