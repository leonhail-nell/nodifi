import { NavigationBack } from '@/components/common/NavigationBack.component';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  RoleTreeDrawerProvider,
  RoleTreeListView,
  useDeleteNode,
  useGuarantorRoleTree,
  useNavigation,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { useNavigate } from 'react-router-dom';

export const GuarantorListView = () => {
  const navigate = useNavigate();
  const { application, structure } = useValidatedParams(['application', 'structure']);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.application.individual.href(application)),
    navigateLabel: 'Application',
  });
  const { addNotification } = useNotifications();
  const { mutate: deleteNode } = useDeleteNode();

  const { data: roleTree, isLoading } = useGuarantorRoleTree(application);

  const handleNodeClick = useCallback(
    (childId?: string) => {
      if (!childId) {
        console.error('Missing child id to navigate to node');
        return;
      }

      navigate(
        paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
          application,
          structure,
          childId
        )
      );
    },
    [application, navigate, structure]
  );

  const handleNodeDelete = useCallback(
    (childId?: string) => {
      if (!childId) {
        console.error('Missing child id needed to delete a node');
        return;
      }

      deleteNode(
        { application, node: childId },
        {
          onSuccess: () => addNotification({ title: 'Node deleted successfully', severity: 'success' }),
          onError: () => addNotification({ title: 'Error deleting node', severity: 'error' }),
        }
      );
    },
    [addNotification, application, deleteNode]
  );

  const handleStructureDelete = useCallback(
    (structureId?: string) => {
      if (!structureId || !roleTree?.structures) {
        console.error('Missing structure id needed to delete a guarantor');
        return;
      }

      deleteNode(
        { application, node: structureId },
        {
          onSuccess: () => {
            addNotification({ title: 'Guarantor deleted successfully', severity: 'success' });

            // Find the first structure id that is not the current structure
            const nextStructure = roleTree.structures.find(
              (s: App.ApplicationForms.RoleTree.Data.Responses.NodeData) => s.id !== structureId
            );

            navigate(
              nextStructure
                ? paths.applications.application.individual.guarantor.roleTree.structure.href(
                    application,
                    nextStructure?.id || ''
                  )
                : paths.applications.application.individual.guarantor.noGuarantor.href(application)
            );
          },
          onError: () => addNotification({ title: 'Error deleting guarantor', severity: 'error' }),
        }
      );
    },
    [addNotification, application, deleteNode, navigate, roleTree?.structures]
  );

  return (
    <PageContainer disableGutters={false} size={'md'}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Guarantors'}
        />
      </PageHeader>

      <PageContent isLoading={isLoading}>
        <RoleTreeDrawerProvider application={application}>
          <RoleTreeListView
            roleTree={roleTree}
            partKindId={NodifiEnumKindsPart.Guarantor}
            application={application}
            currentStructureId={structure}
            handleNodeClick={handleNodeClick}
            handleNodeDelete={handleNodeDelete}
            handleStructureDelete={handleStructureDelete}
          />
        </RoleTreeDrawerProvider>
      </PageContent>
    </PageContainer>
  );
};
