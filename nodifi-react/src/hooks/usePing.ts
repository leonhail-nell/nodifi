import { useHttpClientContext } from '@/providers';
import { useMutation, useQuery } from '@tanstack/react-query';

export const usePing = () => {
  const { client } = useHttpClientContext();

  return {
    getPing: useQuery({
      queryKey: ['getPing'],
      queryFn: () => client.get('ping', { foo: 'bar' }),
    }),
    postPing: useMutation({
      mutationFn: () => client.post('ping', { foo: 'bar' }),
    }),
  };
};
