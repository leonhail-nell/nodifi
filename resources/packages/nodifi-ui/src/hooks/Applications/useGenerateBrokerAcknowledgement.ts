import { useDownload } from '@/hooks';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type GenerateBrokerAcknowledgementRequest = {
  application?: string;
  person?: string;
};

export const useGenerateBrokerAcknowledgement = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();
  const { download } = useDownload();

  return useMutation({
    mutationFn: ({ application, person }: GenerateBrokerAcknowledgementRequest) =>
      client.post<Blob>(
        `applications/${application}/enablement/broker-acknowledgement/recipients/${person}/generate`,
        undefined,
        {
          responseType: 'blob',
        }
      ),
    onSuccess: (data, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });

      download({
        data,
        filename: `test`,
      });
    },
  });
};
