import { Stack, Typography } from '@mui/material';
import { CrmEnumsEntityType, TypeOfCrmEnumsEntityType } from '@nodifi/types';
import { RelationshipsListView } from './common/RelationshipsListView.component';

export const RelationshipsContent = ({
  relationships,
  onRemoveRelationship,
  isLoading,
  entityType,
}: {
  relationships?: App.Crm.Data.Responses.RelationshipsData;
  onRemoveRelationship?: (node: App.Crm.Data.Responses.TreeData, parent?: App.Crm.Data.Responses.TreeData) => void;
  isLoading?: boolean;
  entityType: TypeOfCrmEnumsEntityType;
}) => {
  return (
    <Stack spacing={4}>
      <Stack spacing={1.5}>
        <Stack spacing={0.5}>
          <Typography variant={'h4'}>Connected Organisations</Typography>

          <Typography variant={'small'} color={'text.secondary'}>
            {entityType === CrmEnumsEntityType.Individual
              ? 'Organisations where this individual is a beneficial owner, director, partner or trustee for.'
              : 'Parent organisations who hold an interest in this organisation.'}
          </Typography>
        </Stack>

        <RelationshipsListView
          data={relationships?.connectedOrganisations || []}
          noDataLabel={'No connected organisations.'}
          isLoading={isLoading}
          handleNodeDelete={onRemoveRelationship}
        />
      </Stack>
      <Stack spacing={1.5}>
        <Stack spacing={0.5}>
          <Typography variant={'h4'}>Related Entities</Typography>

          <Typography variant={'small'} color={'text.secondary'}>
            {entityType === CrmEnumsEntityType.Individual
              ? 'Organisations and individuals this individual provides professional services or is guarantor for.'
              : 'Organisations and individuals this organisation provides professional services or is guarantor for.'}
          </Typography>
        </Stack>

        <RelationshipsListView
          data={relationships?.relatedEntities || []}
          noDataLabel={'No related entities.'}
          isLoading={isLoading}
          handleNodeDelete={onRemoveRelationship}
        />
      </Stack>
      <Stack spacing={1.5}>
        <Stack spacing={0.5}>
          <Typography variant={'h4'}>Professional Contacts</Typography>

          <Typography variant={'small'} color={'text.secondary'}>
            {entityType === CrmEnumsEntityType.Individual
              ? 'Organisations and individuals who provide professional services for this individual.'
              : 'Organisations and individuals who provide professional services to this organisation.'}
          </Typography>
        </Stack>

        <RelationshipsListView
          data={relationships?.professionalContacts || []}
          noDataLabel={'No professional contacts.'}
          isLoading={isLoading}
          handleNodeDelete={onRemoveRelationship}
        />
      </Stack>
    </Stack>
  );
};
