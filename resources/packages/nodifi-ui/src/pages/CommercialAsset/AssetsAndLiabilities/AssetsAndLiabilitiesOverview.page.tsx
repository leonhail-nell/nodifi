import {
  AssetsAndLiabilitiesTable,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleProps,
} from '@/components';
import { useBusinessAssetsAndLiabilities, useNode } from '@/hooks';
import { usePersonAssetsAndLiabilities } from '@/hooks/ConsumerAsset/AssetsAndLiabilities/usePersonAssetsAndLiabilities';
import { NodifiEnumKindsPerson } from '@/types/enums';
import Add from '@mui/icons-material/Add';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const AssetsAndLiabilitiesOverview = () => {
  const { application, node: nodeId } = useParams();
  const { data: node } = useNode(application, nodeId);
  const isPerson = node?.entity.parentKind.id === NodifiEnumKindsPerson.Person;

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
  const navigate = useNavigate();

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

  const handleClickRow = useCallback(
    (id: string, kind: string) => {
      navigate(`./${node?.id}/${id}/${kind}/edit`);
    },
    [navigate, node?.id]
  );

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
            showOwners={isPerson}
          />
        ) : (
          businessAssetsAndLiabilitiesIsSuccess && (
            <AssetsAndLiabilitiesTable assetsLiabilities={businessAssetsAndLiabilities} onClickRow={handleClickRow} />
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
