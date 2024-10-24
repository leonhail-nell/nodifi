import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

type UseSendBidRequest = {
  application?: string;
};

export const useSendBid = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({ application }: UseSendBidRequest) => {
      return client.post(`applications/${application}/enablement/bid/send`);
    },
  });
};
