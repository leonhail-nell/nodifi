import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';

interface BoxTokenData {
  boxToken: string;
}

interface UseBoxTokenProps {
  folderId: string;
}

export const useBoxToken = ({ folderId }: UseBoxTokenProps) => {
  const { client } = useHttpClientContext();

  return {
    getBoxToken: useQuery<BoxTokenData>({
      queryKey: ['lender-resources', 'box-token', folderId],
      queryFn: () => client.get('lender-resources/box-token', { folderId }),
    }),
  };
};
