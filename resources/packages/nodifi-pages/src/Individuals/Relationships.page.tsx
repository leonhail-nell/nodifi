import {
  AddConnectionDrawer,
  Modal,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  RelationshipsContent,
  useGetIndividualRelationships,
  useModal,
  useNotifications,
  useRemoveIndividualRelationship,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback } from 'react';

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

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Relationships'} />
      </PageHeader>
      <PageContent>
        <RelationshipsContent
          relationships={data}
          onRemoveRelationship={handleRemoveRelationship}
          onClickAddRelationship={open}
        />
        <AddConnectionDrawer />
      </PageContent>
    </PageContainer>
  );
};

export default Relationships;
