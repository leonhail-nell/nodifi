import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { RelationshipsListView } from './common/RelationshipsListView.component';

export const RelationshipsContent = ({
  relationships,
  onRemoveRelationship,
  onClickAddRelationship,
  isLoading,
}: {
  relationships?: App.Crm.Data.Responses.RelationshipsData;
  onRemoveRelationship?: (node: App.Crm.Data.Responses.TreeData, parent?: App.Crm.Data.Responses.TreeData) => void;
  onClickAddRelationship?: () => void;
  isLoading?: boolean;
}) => {
  return (
    <Stack spacing={2}>
      <Stack spacing={1}>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
          <Typography variant={'h4'}>Connected Organisations</Typography>

          <Button variant={'text'} color={'info'} startIcon={<Add />} onClick={onClickAddRelationship}>
            Relationship
          </Button>
        </Stack>

        <RelationshipsListView
          data={relationships?.connectedOrganisations || []}
          noDataLabel={'No connected organisations available.'}
          isLoading={isLoading}
          handleNodeDelete={onRemoveRelationship}
        />
      </Stack>
      <Stack spacing={1}>
        <Typography variant={'h4'}>Related Entities</Typography>

        <RelationshipsListView
          data={relationships?.relatedEntities || []}
          noDataLabel={'No related entities available.'}
          isLoading={isLoading}
          handleNodeDelete={onRemoveRelationship}
        />
      </Stack>
      <Stack spacing={1}>
        <Typography variant={'h4'}>Professional Contacts</Typography>

        <RelationshipsListView
          data={relationships?.professionalContacts || []}
          noDataLabel={'No professional contacts available.'}
          isLoading={isLoading}
          handleNodeDelete={onRemoveRelationship}
        />
      </Stack>
    </Stack>
  );
};
