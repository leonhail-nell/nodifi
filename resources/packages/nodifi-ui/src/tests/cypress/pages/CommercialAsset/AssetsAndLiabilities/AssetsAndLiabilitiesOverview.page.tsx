import Add from '@mui/icons-material/Add';
import { NodifiEnumKindsPerson } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AssetsAndLiabilitiesTable,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleProps,
} from '../../../../../components';
import {
  useBusinessAssetsAndLiabilities,
  useDownloadBusinessStatementOfPosition,
  useDownloadPersonStatementOfPosition,
  useNode,
  usePersonAssetsAndLiabilities,
} from '../../../../../hooks';
import { useNotifications } from '../../../../../providers';

export const AssetsAndLiabilitiesOverview = () => {
  const { application, node: nodeId } = useParams();
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { data: node } = useNode(application, nodeId);
  const { mutate: downloadBusinessPdf } = useDownloadBusinessStatementOfPosition();
  const { mutate: downloadPersonPdf } = useDownloadPersonStatementOfPosition();

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Add',
        onClick: () => navigate(`./${node?.id}/create`),
        icon: Add,
        variant: 'contained',
      },
    ];
  }, [navigate, node?.id]);

  const isPerson = useMemo(() => node?.entity.parentKind.id === NodifiEnumKindsPerson.Person, [node]);

  const handleClickRow = useCallback(
    (id: string, kind: string) => {
      navigate(`./${node?.id}/${id}/${kind}/edit`);
    },
    [navigate, node?.id]
  );

  const {
    data: personAssetsAndLiabilities,
    isLoading: personAssetsAndLiabilitiesIsLoading,
    isSuccess: personAssetsAndLiabilitiesIsSuccess,
  } = usePersonAssetsAndLiabilities(application, node?.entity.id, isPerson);
  const {
    data: businessAssetsAndLiabilities,
    isLoading: businessAssetsAndLiabilitiesIsLoading,
    isSuccess: businessAssetsAndLiabilitiesIsSuccess,
  } = useBusinessAssetsAndLiabilities(application, node?.entity.id, !isPerson);

  const handleGeneratePdf = useCallback(async () => {
    if (!node?.entity.id || !application) {
      return;
    }

    if (isPerson) {
      downloadPersonPdf(
        { application, person: node.entity.id },
        {
          onError: () => addNotification({ title: 'Failed to download PDF', severity: 'error' }),
        }
      );
      return;
    }

    downloadBusinessPdf(
      { application, business: node.entity.id },
      {
        onError: () => addNotification({ title: 'Failed to download PDF', severity: 'error' }),
      }
    );
  }, [addNotification, application, downloadBusinessPdf, downloadPersonPdf, isPerson, node?.entity.id]);

  if ((isPerson && personAssetsAndLiabilitiesIsLoading) || (!isPerson && businessAssetsAndLiabilitiesIsLoading)) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Assets & Liabilities" actions={pageActions} />
      </PageHeader>

      <PageContent flexGrow={1}>
        {isPerson && personAssetsAndLiabilitiesIsSuccess ? (
          <AssetsAndLiabilitiesTable
            assetsLiabilities={personAssetsAndLiabilities}
            onClickRow={handleClickRow}
            onDownload={handleGeneratePdf}
            showOwners
          />
        ) : (
          businessAssetsAndLiabilitiesIsSuccess && (
            <AssetsAndLiabilitiesTable
              assetsLiabilities={businessAssetsAndLiabilities}
              onClickRow={handleClickRow}
              onDownload={handleGeneratePdf}
            />
          )
        )}
      </PageContent>

      <PageActions
        primaryAction={isPerson ? { text: 'Next', onClick: () => navigate('../expenses') } : undefined}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../income'),
        }}
      />
    </PageContainer>
  );
};
export default AssetsAndLiabilitiesOverview;
