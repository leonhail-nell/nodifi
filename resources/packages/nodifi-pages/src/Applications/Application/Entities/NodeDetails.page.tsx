import { Stack } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPerson } from '@nodifi/types';
import {
  NavigationBack,
  Node,
  NodeBusinessDetails,
  NodeBusinessPersonDetails,
  NodeCommercialDetails,
  NodeCommercialPersonDetails,
  PageContainer,
  PageContent,
  PageLoader,
  ScrollToSection,
  ScrollToSectionSidebar,
  useApplicationType,
  useGetIndividualBusinessDetails,
  useGetIndividualPersonDetails,
  useNode,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router';

const NodeDetails = () => {
  const { isCommercial } = useApplicationType();
  const { application, structure, node: nodeId } = useParams();
  const { data: node, isFetching: isNodeFetching, isSuccess } = useNode(application, nodeId, { throwOnError: true });

  const { data: individualPersonData, isFetching: personDetailsLoading } = useGetIndividualPersonDetails(
    application,
    node?.entity.id,
    { throwOnError: true },
    node?.entity.kind.id === NodifiEnumKindsPerson.Individual
  );
  const { data: individualBusinessData, isFetching: businessDetailsLoading } = useGetIndividualBusinessDetails(
    application,
    node?.entity.id,
    { throwOnError: true },
    node?.entity.kind.id !== NodifiEnumKindsPerson.Individual
  );
  const navigate = useNavigate();

  const handleDetailsEdit = useCallback(() => {
    if (isCommercial) {
      return navigate(
        paths.applications.application.commercial.discovery.roleTree.structure.node.details.href(
          application,
          structure,
          nodeId
        )
      );
    }

    return navigate(
      paths.applications.application.business.entityStructure.roleTree.structure.node.details.href(
        application,
        structure,
        nodeId
      )
    );
  }, [navigate, structure, nodeId, application, isCommercial]);

  const handleGeneralExpensesEdit = useCallback(() => {
    if (isCommercial) {
      return navigate(
        paths.applications.application.commercial.discovery.roleTree.structure.node.expenses.href(
          application,
          structure,
          nodeId
        )
      );
    }

    return navigate(
      paths.applications.application.business.entityStructure.roleTree.structure.node.expenses.href(
        application,
        structure,
        nodeId
      )
    );
  }, [navigate, structure, nodeId, application, isCommercial]);

  const handleAssetsLiabilitiesEdit = useCallback(() => {
    if (isCommercial) {
      return navigate(
        paths.applications.application.commercial.discovery.roleTree.structure.node.assetsAndLiabilities.href(
          application,
          structure,
          nodeId
        )
      );
    }

    return navigate(
      paths.applications.application.business.entityStructure.roleTree.structure.node.assetsAndLiabilities.href(
        application,
        structure,
        nodeId
      )
    );
  }, [navigate, structure, nodeId, application, isCommercial]);

  const handleFinancialsEdit = useCallback(() => {
    return navigate(
      paths.applications.application.business.entityStructure.roleTree.structure.node.income.href(
        application,
        structure,
        nodeId
      )
    );
  }, [navigate, structure, nodeId, application]);

  const sections = useMemo(() => {
    return [
      { id: 'details', label: 'Details' },
      { id: 'generalExpenses', label: 'General Expenses' },
      { id: 'assetsLiabilities', label: 'Assets & Liabilities' },
    ];
  }, []);

  if (isNodeFetching || personDetailsLoading || businessDetailsLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageContent sx={{ height: '100%', minHeight: 0, overflow: 'hidden', mt: 2, pb: 0 }}>
        <ScrollToSection
          sections={sections}
          renderContent={({ registerRef, currentSection, handleScrollToSection }) => (
            <>
              <Stack spacing={2}>
                <NavigationBack
                  to={paths.applications.application.entities.structure.href(application, structure)}
                  label={'Back'}
                  direction={'column'}
                  buttonProps={{ fullWidth: true }}
                />

                {isSuccess && (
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
                )}
              </Stack>

              {node?.entity.kind.id === NodifiEnumKindsPerson.Individual ? (
                isCommercial ? (
                  <NodeCommercialPersonDetails
                    registerRef={registerRef}
                    handleDetailsEdit={handleDetailsEdit}
                    handleGeneralExpensesEdit={handleGeneralExpensesEdit}
                    handleAssetsLiabilitiesEdit={handleAssetsLiabilitiesEdit}
                    individualPersonData={individualPersonData}
                  />
                ) : (
                  <NodeBusinessPersonDetails
                    registerRef={registerRef}
                    handleDetailsEdit={handleDetailsEdit}
                    handleGeneralExpensesEdit={handleGeneralExpensesEdit}
                    handleAssetsLiabilitiesEdit={handleAssetsLiabilitiesEdit}
                    individualPersonData={individualPersonData}
                  />
                )
              ) : isCommercial ? (
                <NodeCommercialDetails
                  registerRef={registerRef}
                  handleDetailsEdit={handleDetailsEdit}
                  individualBusinessData={individualBusinessData}
                />
              ) : (
                <NodeBusinessDetails
                  registerRef={registerRef}
                  handleDetailsEdit={handleDetailsEdit}
                  handleAssetsLiabilitiesEdit={handleAssetsLiabilitiesEdit}
                  handleFinancialsEdit={handleFinancialsEdit}
                  individualBusinessData={individualBusinessData}
                />
              )}
            </>
          )}
        />
      </PageContent>
    </PageContainer>
  );
};

export default NodeDetails;
