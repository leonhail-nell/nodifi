import Add from '@mui/icons-material/Add';
import { CrmEnumsEntityType } from '@nodifi/types';
import {
  ActionButtons,
  AddConnectionDrawer,
  Modal,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  RelationshipsContent,
  useGetIndividualRelationships,
  useModal,
  useNotifications,
  useRemoveIndividualRelationship,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';

const Relationships = () => {
  const { individual } = useValidatedParams(['individual']);
  const { data } = useGetIndividualRelationships(individual);
  const { mutate: removeRelationship } = useRemoveIndividualRelationship();
  const { addNotification } = useNotifications();
  const [open] = useModal(Modal.AddConnectionDrawer);

  const handleRemoveRelationship = useCallback(
    (node: App.Crm.Data.Responses.TreeData, parent?: App.Crm.Data.Responses.TreeData) => {
      removeRelationship(
        {
          individual,
          partId: parent?.edgeId ?? node.edgeId,
          keyIndividualId: parent ? node.nodeId : undefined,
          entityType: parent?.entityType ?? node?.entityType,
          entityId: parent?.nodeId ?? node?.nodeId,
        },
        {
          onSuccess: () => {
            addNotification({ title: 'Relationship removed successfully', severity: 'success' });
          },
          onError: () => {
            addNotification({ title: 'Error removing relationship', severity: 'error' });
          },
        }
      );
    },
    [removeRelationship, individual, addNotification]
  );

  const pageActions = useMemo(
    (): ActionButtons[] => [{ label: 'Relationship', startIcon: Add, onClick: open }],
    [open]
  );

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle
          variant={'flexible'}
          title={'Relationships'}
          endAdornment={<PageTitleActionButtons actions={pageActions} />}
        />
      </PageHeader>
      <PageContent>
        <RelationshipsContent
          relationships={data}
          onRemoveRelationship={handleRemoveRelationship}
          entityType={CrmEnumsEntityType.Individual}
        />
        <AddConnectionDrawer />
      </PageContent>
    </PageContainer>
  );
};

export default Relationships;
