import { useCallback } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { AssetsAndLiabilitiesTable, PageLoader } from '../../../components';
import { useAssetsAndLiabilities, useDownloadPersonStatementOfPosition } from '../../../hooks';
import { useNotifications } from '../../../providers';

export interface AssetsAndLiabilitiesIndexProps {
  household?: boolean;
}

export const AssetsAndLiabilitiesIndex = ({ household = false }: AssetsAndLiabilitiesIndexProps) => {
  const { application, person } = useParams();
  const {
    data: assetsAndLiabilities,
    isFetching,
    isSuccess,
  } = useAssetsAndLiabilities(application, { useErrorBoundary: true });
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { mutate: downloadPersonPdf } = useDownloadPersonStatementOfPosition();

  const handleClickRow = useCallback(
    (id: string, kind: string) => {
      if (household) {
        return navigate(`../household/${id}/${kind}/edit`);
      }

      navigate(`../${person}/${id}/${kind}/edit`);
    },
    [household, navigate, person]
  );

  const handleGeneratePdf = useCallback(async () => {
    if (!application || (!household && !person)) {
      return;
    }

    downloadPersonPdf(
      { application, person },
      {
        onError: () => addNotification({ title: 'Failed to download PDF', severity: 'error' }),
      }
    );
  }, [addNotification, application, downloadPersonPdf, household, person]);

  if (isFetching && !isSuccess) {
    return <PageLoader isLoading />;
  }

  const data = household
    ? assetsAndLiabilities?.household
    : isSuccess && Object.values(assetsAndLiabilities).find((personData) => personData?.id === person);

  if (!data) {
    throw new Error('No data found');
  }

  return (
    <AssetsAndLiabilitiesTable
      key={data.id}
      assetsLiabilities={data}
      onClickRow={handleClickRow}
      onDownload={handleGeneratePdf}
      showOwners
    />
  );
};
export default AssetsAndLiabilitiesIndex;
