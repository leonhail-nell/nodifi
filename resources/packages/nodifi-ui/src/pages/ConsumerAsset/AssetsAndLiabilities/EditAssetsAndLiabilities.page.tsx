import { useIsFetching } from '@tanstack/react-query';
import { useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  EditAssetsAndLiabilitiesComponentMapperForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '../../../components';
import { subtitleMap } from '../../../constants';
import { useApplicants, useNode } from '../../../hooks';

type EditAssetsAndLiabilitiesProps = {
  isCommercial?: boolean;
  backButtonProps: {
    to: string;
  };
};

export const EditAssetsAndLiabilities = ({ isCommercial = false, backButtonProps }: EditAssetsAndLiabilitiesProps) => {
  const { application, kind, node: nodeId } = useParams();
  const { data: node } = useNode(application, nodeId);
  const { data: dataApplicants, isSuccess } = useApplicants(application);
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

  const applicants = useMemo(() => {
    if (isCommercial && node) {
      return [node];
    }

    return dataApplicants ?? [];
  }, [isCommercial, dataApplicants, node]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack buttonProps={{ onClick: () => navigate(backButtonProps.to) }} label="Assets & Liabilities" />

        <PageTitle title={'Edit Record'} subtitle={subtitleMap(kind)} />
      </PageHeader>

      <PageContent pb={0} isLoading={isAssetFetching || isLiabilityFetching || isAssetWithLiabilityFetching}>
        {isSuccess && kind ? (
          <EditAssetsAndLiabilitiesComponentMapperForm
            kind={kind}
            applicants={applicants}
            backButtonProps={backButtonProps}
          />
        ) : (
          <PageLoader isLoading />
        )}
      </PageContent>
    </PageContainer>
  );
};
export default EditAssetsAndLiabilities;
