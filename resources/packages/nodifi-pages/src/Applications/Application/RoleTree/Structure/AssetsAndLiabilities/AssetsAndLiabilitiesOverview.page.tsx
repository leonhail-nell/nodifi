import Add from '@mui/icons-material/Add';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPerson } from '@nodifi/types';
import {
  ActionButtons,
  AssetsAndLiabilitiesTable,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleActionButtons,
  useApplicationType,
  useBusinessAssetsAndLiabilities,
  useDownloadBusinessStatementOfPosition,
  useDownloadPersonStatementOfPosition,
  useNode,
  useNotifications,
  usePersonAssetsAndLiabilities,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router';

const AssetsAndLiabilitiesOverview = () => {
  const { application, structure, node: nodeId } = useParams();
  const navigate = useNavigate();
  const { isIndividualForBusiness, isCommercial } = useApplicationType();
  const { addNotification } = useNotifications();
  const { data: node } = useNode(application, nodeId);
  const { mutate: downloadBusinessPdf } = useDownloadBusinessStatementOfPosition();
  const { mutate: downloadPersonPdf } = useDownloadPersonStatementOfPosition();

  const { back, next, createRedirect } = useMemo(() => {
    if (isIndividualForBusiness) {
      return {
        back: paths.applications.application.individual.guarantor.roleTree.structure.node.income.href(
          application,
          structure,
          nodeId
        ),
        next: paths.applications.application.individual.guarantor.roleTree.structure.node.expenses.href(
          application,
          structure,
          nodeId
        ),
        createRedirect:
          paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.entity.create.href(
            application,
            structure,
            nodeId,
            node?.id
          ),
      };
    }

    if (isCommercial) {
      return {
        back: paths.applications.application.commercial.discovery.roleTree.structure.node.income.href(
          application,
          structure,
          nodeId
        ),
        next: paths.applications.application.commercial.discovery.roleTree.structure.node.expenses.href(
          application,
          structure,
          nodeId
        ),
        createRedirect:
          paths.applications.application.commercial.discovery.roleTree.structure.node.assetsAndLiabilities.entity.create.href(
            application,
            structure,
            nodeId,
            node?.id
          ),
      };
    }

    return {
      back: paths.applications.application.business.entityStructure.roleTree.structure.node.income.href(
        application,
        structure,
        nodeId
      ),
      next: paths.applications.application.business.entityStructure.roleTree.structure.node.expenses.href(
        application,
        structure,
        nodeId
      ),
      createRedirect:
        paths.applications.application.business.entityStructure.roleTree.structure.node.assetsAndLiabilities.entity.create.href(
          application,
          structure,
          nodeId,
          node?.id
        ),
    };
  }, [isIndividualForBusiness, application, structure, nodeId, node?.id, isCommercial]);

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'Add',
        onClick: () => navigate(createRedirect),
        startIcon: Add,
        variant: 'contained',
      },
    ];
  }, [navigate, createRedirect]);

  const isPerson = useMemo(() => node?.entity.parentKind.id === NodifiEnumKindsPerson.Person, [node]);

  const handleClickRow = useCallback(
    (id: string, kind: string) => {
      if (isIndividualForBusiness) {
        return navigate(
          paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.entity.asset.kind.edit.href(
            application,
            structure,
            nodeId,
            node?.id,
            id,
            kind
          )
        );
      }

      if (isCommercial) {
        return navigate(
          paths.applications.application.commercial.discovery.roleTree.structure.node.assetsAndLiabilities.entity.asset.kind.edit.href(
            application,
            structure,
            nodeId,
            node?.id,
            id,
            kind
          )
        );
      }

      return navigate(
        paths.applications.application.business.entityStructure.roleTree.structure.node.assetsAndLiabilities.entity.asset.kind.edit.href(
          application,
          structure,
          nodeId,
          node?.id,
          id,
          kind
        )
      );
    },
    [navigate, node?.id, application, structure, nodeId, isCommercial, isIndividualForBusiness]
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
        <PageTitle title="Assets & Liabilities" endAdornment={<PageTitleActionButtons actions={pageActions} />} />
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
        primaryAction={isPerson ? { text: 'Next', onClick: () => navigate(next) } : undefined}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate(back),
        }}
      />
    </PageContainer>
  );
};

export default AssetsAndLiabilitiesOverview;
