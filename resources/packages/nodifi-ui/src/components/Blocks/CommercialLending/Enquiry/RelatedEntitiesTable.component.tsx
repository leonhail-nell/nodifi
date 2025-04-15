import { Stack, Table, TableBody, TableCell, TableHead, TableRow, Typography } from '@mui/material';
import { memo } from 'react';
import { PageLoader } from '../../../common/Page/PageLoader';

export interface RelatedEntitiesTableProps {
  relatedEntities: App.Data.Applications.BusinessData[];
  isRelatedEntitiesSuccess?: boolean;
  isRelatedEntitiesLoading?: boolean;
  isRelatedEntitiesError?: boolean;
}

export const RelatedEntitiesTable = ({
  relatedEntities,
  isRelatedEntitiesError,
  isRelatedEntitiesLoading,
  isRelatedEntitiesSuccess,
}: RelatedEntitiesTableProps) => {
  const RelatedEntityRow = memo(({ row }: { row: App.Data.Applications.BusinessData }) => {
    return (
      <TableRow>
        <TableCell>
          <Typography>{row.registeredBusinessName}</Typography>
        </TableCell>
        <TableCell>
          <Typography>{row.kind?.name}</Typography>
        </TableCell>
        <TableCell>
          <Typography>{row.natureOfBusiness}</Typography>
        </TableCell>
      </TableRow>
    );
  });

  return (
    <Stack direction={'column'} justifyContent={'space-between'} spacing={2}>
      <Typography variant={'h4'}>Related Entities</Typography>

      <Table data-testid={'related-entities-table'}>
        <TableHead>
          <TableRow>
            <TableCell>Name</TableCell>
            <TableCell>Type</TableCell>
            <TableCell>Relation</TableCell>
          </TableRow>
        </TableHead>
        <TableBody>
          {isRelatedEntitiesLoading && (
            <TableRow>
              <TableCell colSpan={12} align={'center'}>
                <PageLoader isLoading />
              </TableCell>
            </TableRow>
          )}

          {isRelatedEntitiesError && (
            <TableRow>
              <TableCell colSpan={12} align={'center'}>
                <Typography>Unable to fetch related entities at this time</Typography>
              </TableCell>
            </TableRow>
          )}

          {isRelatedEntitiesSuccess && !relatedEntities.length && (
            <TableRow>
              <TableCell colSpan={12}>
                <Typography>No related entities.</Typography>
              </TableCell>
            </TableRow>
          )}

          {isRelatedEntitiesSuccess &&
            !!relatedEntities.length &&
            relatedEntities.map((entity) => <RelatedEntityRow row={entity} />)}
        </TableBody>
      </Table>
    </Stack>
  );
};
