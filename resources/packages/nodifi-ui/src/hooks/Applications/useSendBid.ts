import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

type UseSendBidRequest = {
  application?: string;
};

export const useSendBid = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({ application }: UseSendBidRequest) => {
      return client.post<App.Data.FileDownloadData>(`applications/${application}/enablement/bid/send`);
    },
    onSuccess: (data) => {
      if (!data.uri) return;
      window.open(data.uri, '_tab');
    },
  });
};
