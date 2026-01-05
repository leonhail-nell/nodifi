import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  EditAssetsAndLiabilitiesComponentMapperForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  subtitleMap,
  useApplicants,
  useApplicationType,
  useNode,
} from '@nodifi/ui';
import { useIsFetching } from '@tanstack/react-query';
import { useMemo } from 'react';
import { useMatch, useNavigate, useParams } from 'react-router';

const EditAssetsAndLiabilities = () => {
  const { application, kind, structure, node: nodeId } = useParams();
  const { data: node } = useNode(application, nodeId);
  const { data: dataApplicants, isSuccess } = useApplicants(application);
  const isGuarantorRoutes = useMatch('/v2/applications/:application/individual/guarantor/*');
  const { isIndividualNotForBusiness, isCommercial, isIndividualForBusiness } = useApplicationType();
  const navigate = useNavigate();
  const isAssetFetching = Boolean(
    useIsFetching({ queryKey: ['applications', application, 'forms', 'assets-liabilities', 'assets'] })
  );
  const isLiabilityFetching = Boolean(
    useIsFetching({ queryKey: ['applications', application, 'forms', 'assets-liabilities', 'liabilities'] })
  );
  const isAssetWithLiabilityFetching = Boolean(
    useIsFetching({ queryKey: ['applications', application, 'forms', 'assets-liabilities', 'assets'] })
  );

  if (!kind) {
    throw new Error('Kind is required');
  }

  const { to, isCommercialApp } = useMemo(() => {
    if (isIndividualForBusiness || isIndividualNotForBusiness) {
      if (isGuarantorRoutes) {
        return {
          to: paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.href(
            application,
            structure,
            nodeId
          ),
          isCommercial: true,
        };
      }

      return {
        to: paths.applications.application.individual.assetsAndLiabilities.href(application),
        isCommercial: false,
      };
    }

    if (isCommercial) {
      return {
        to: paths.applications.application.commercial.discovery.roleTree.structure.node.assetsAndLiabilities.href(
          application,
          structure,
          nodeId
        ),
        isCommercialApp: true,
      };
    }

    return {
      to: paths.applications.application.business.entityStructure.roleTree.structure.node.assetsAndLiabilities.href(
        application,
        structure,
        nodeId
      ),
      isCommercialApp: true,
    };
  }, [
    isCommercial,
    isGuarantorRoutes,
    isIndividualForBusiness,
    isIndividualNotForBusiness,
    application,
    structure,
    nodeId,
  ]);

  const applicants = useMemo(() => {
    if (isCommercialApp && node) {
      return [node];
    }

    return dataApplicants ?? [];
  }, [isCommercialApp, dataApplicants, node]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack buttonProps={{ onClick: () => navigate(to) }} label="Assets & Liabilities" />}
          title={'Edit Record'}
          subtitle={subtitleMap(kind)}
        />
      </PageHeader>

      <PageContent pb={0} isLoading={isAssetFetching || isLiabilityFetching || isAssetWithLiabilityFetching}>
        {isSuccess && kind ? (
          <EditAssetsAndLiabilitiesComponentMapperForm kind={kind} applicants={applicants} backButtonProps={{ to }} />
        ) : (
          <PageLoader isLoading />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default EditAssetsAndLiabilities;
