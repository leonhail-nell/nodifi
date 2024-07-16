import { AssetsAndLiabilitiesTable, PageLoader } from '@/components';
import { useAssetsAndLiabilities } from '@/hooks';
import { useParams } from 'react-router-dom';

export interface AssetsAndLiabilitiesIndexProps {
  household?: boolean;
}

export const AssetsAndLiabilitiesIndex = ({ household = false }: AssetsAndLiabilitiesIndexProps) => {
  const { application, person } = useParams();
  const { data: assetsAndLiabilities, isFetching, isSuccess } = useAssetsAndLiabilities(application);

  if (isFetching && !isSuccess) {
    return <PageLoader isLoading />;
  }

  const data = household
    ? assetsAndLiabilities?.household
    : isSuccess && Object.values(assetsAndLiabilities).find((personData) => personData?.id === person);

  if (!data) {
    throw new Error('No data found');
  }

  return <AssetsAndLiabilitiesTable key={data.id} data={data} />;
};
