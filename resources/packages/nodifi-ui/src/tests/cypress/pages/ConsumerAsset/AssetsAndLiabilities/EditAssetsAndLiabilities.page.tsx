import { useIsFetching } from '@tanstack/react-query';
import { useMemo } from 'react';
import { useMatch, useNavigate, useParams } from 'react-router-dom';
import {
  EditAssetsAndLiabilitiesComponentMapperForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '../../../../../components';
import { subtitleMap } from '../../../../../constants';
import { useApplicants, useApplicationType, useNode } from '../../../../../hooks';

export const EditAssetsAndLiabilities = () => {
  const { application, kind, node: nodeId } = useParams();
  const { data: node } = useNode(application, nodeId);
  const { data: dataApplicants, isSuccess } = useApplicants(application);
  const isGuarantorRoutes = useMatch('/v2/applications/:application/individual/guarantor/*');
  const { isCommercial, isIndividualNotForBusiness, isBusiness, isIndividualForBusiness } = useApplicationType();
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
        return { to: '../../../../../../', isCommercial: true };
      }

      return { to: '../../../', isCommercial: false };
    }

    return { to: '../../../../../../', isCommercialApp: isCommercial || isBusiness };
  }, [isCommercial, isBusiness, isGuarantorRoutes, isIndividualForBusiness, isIndividualNotForBusiness]);

  const applicants = useMemo(() => {
    if (isCommercialApp && node) {
      return [node];
    }

    return dataApplicants ?? [];
  }, [isCommercialApp, dataApplicants, node]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack buttonProps={{ onClick: () => navigate(to) }} label="Assets & Liabilities" />

        <PageTitle title={'Edit Record'} subtitle={subtitleMap(kind)} />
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
