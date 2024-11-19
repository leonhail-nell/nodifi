import {
  AssetsAndLiabilitiesTable,
  BusinessDetails,
  BusinessFinancials,
  NavigationBack,
  Node,
  PageContent,
  PageLoader,
  ScrollToSection,
  ScrollToSectionSidebar,
  SectionHeader,
} from '@/components';
import { ApplicationTypePathname } from '@/constants';
import { useApplication, useGetIndividualBusinessDetails } from '@/hooks';
import { Stack } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const IndividualBusinessDetails = ({
  node,
}: {
  node: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
}) => {
  const { application, structure } = useParams();
  const { data: applicationData } = useApplication(application);
  const { data: individualBusinessData, isLoading } = useGetIndividualBusinessDetails(application, node.entity.id, {
    useErrorBoundary: true,
  });
  const navigate = useNavigate();

  const handleDetailsEdit = useCallback(() => {
    return navigate(
      `../../../../${ApplicationTypePathname(applicationData?.applicationType)}/entity-structure/role-tree/${structure}/${node.id}/details`
    );
  }, [applicationData?.applicationType, navigate, structure, node.id]);

  const handleFinancialsEdit = useCallback(() => {
    return navigate(
      `../../../../${ApplicationTypePathname(applicationData?.applicationType)}/entity-structure/role-tree/${structure}/${node.id}/income`
    );
  }, [navigate, applicationData?.applicationType, structure, node.id]);

  const handleAssetsLiabilitiesEdit = useCallback(() => {
    return navigate(
      `../../../../${ApplicationTypePathname(applicationData?.applicationType)}/entity-structure/role-tree/${structure}/${node.id}/assets-and-liabilities`
    );
  }, [navigate, applicationData?.applicationType, structure, node.id]);

  const sections = useMemo(() => {
    return [
      { id: 'details', label: 'Details' },
      { id: 'financials', label: 'Financials' },
      { id: 'assetsLiabilities', label: 'Assets & Liabilities' },
    ];
  }, []);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContent sx={{ height: '100%', minHeight: 0, overflow: 'hidden', mt: 4, pb: 0 }}>
      <ScrollToSection
        sections={sections}
        renderContent={({ refs, currentSection, handleScrollToSection }) => (
          <>
            <Stack spacing={2}>
              <NavigationBack to={'../../'} label={'Back'} direction={'column'} buttonProps={{ fullWidth: true }} />

              <ScrollToSectionSidebar
                sections={sections}
                currentSection={currentSection}
                handleScrollToSection={handleScrollToSection}
                node={
                  <Node
                    primary
                    hideDeleteAction
                    data={{
                      nodeId: node.id,
                      kindName: node.entity.kind?.name,
                      kindId: node.entity.kind?.id,
                      partKindName: node.kind?.name,
                      partKindId: node.kind?.id,
                      entityName: node.entity.name,
                      abn: 'abn' in node.entity ? node.entity.abn : '',
                      acn: 'acn' in node.entity ? node.entity.acn : '',
                      mobileNumber: 'phone' in node.entity ? node.entity.phone : '',
                      email: 'email' in node.entity ? node.entity.email : '',
                    }}
                  />
                }
              />
            </Stack>

            <Stack flexGrow={1} spacing={4} pb={4} sx={{ overflow: 'hidden' }}>
              <Stack spacing={2} ref={(el) => (refs['details'] = el)}>
                <SectionHeader title={'Details'} onEdit={handleDetailsEdit} />

                <BusinessDetails
                  details={individualBusinessData!.businessDetails}
                  children={individualBusinessData!.businessChildren}
                />
              </Stack>

              <Stack spacing={2} ref={(el) => (refs['financials'] = el)}>
                <SectionHeader title={'Financials'} onEdit={handleFinancialsEdit} />

                <BusinessFinancials income={individualBusinessData!.businessIncome} />
              </Stack>

              <Stack spacing={2} ref={(el) => (refs['assetsLiabilities'] = el)}>
                <SectionHeader title={'Assets & Liabilities'} onEdit={handleAssetsLiabilitiesEdit} />

                <AssetsAndLiabilitiesTable
                  assetsLiabilities={individualBusinessData?.assetsLiabilities}
                  showHeaderTotals
                />
              </Stack>
            </Stack>
          </>
        )}
      />
    </PageContent>
  );
};
