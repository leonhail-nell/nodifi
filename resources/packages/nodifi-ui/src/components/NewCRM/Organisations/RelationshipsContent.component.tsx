// ...existing code...
import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { RoleTreeListViewVariant } from '../../../constants';
import { RoleTreeListView } from '../../common/RoleTreeListView.component';
import roleTree from './OrganisationRelationships.json';

export const RelationshipsContent = () => {
  return (
    <Stack spacing={2}>
      <Stack>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
          <Typography variant={'h4'}>Connected Organisations</Typography>
          <Button variant={'text'} color={'info'} startIcon={<Add />}>
            Relationship
          </Button>
        </Stack>
        <RoleTreeListView
          roleTree={roleTree.connectedOrganisations as App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData}
          currentStructureId={roleTree.connectedOrganisations.structures[0].id}
          variant={RoleTreeListViewVariant.Relationship}
          isReadOnly={true}
        />
      </Stack>
      <Stack>
        <Typography variant={'h4'}>Related Entities</Typography>
        <RoleTreeListView
          roleTree={roleTree.relatedEntities as App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData}
          currentStructureId={roleTree.relatedEntities.structures[0].id}
          variant={RoleTreeListViewVariant.Relationship}
        />
      </Stack>
      <Stack>
        <Typography variant={'h4'}>Professional Contacts</Typography>
        <RoleTreeListView
          roleTree={roleTree.professionalContacts as App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData}
          currentStructureId={roleTree.professionalContacts.structures[0].id}
          variant={RoleTreeListViewVariant.Relationship}
        />
      </Stack>
    </Stack>
  );
};
