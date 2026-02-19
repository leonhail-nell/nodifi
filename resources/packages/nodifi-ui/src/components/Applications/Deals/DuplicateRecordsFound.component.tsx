import OpenInNewOutlined from '@mui/icons-material/OpenInNewOutlined';
import { Alert, FormControlLabel, Stack, Table, TableBody, TableCell, TableContainer, Typography } from '@mui/material';
import { individuals as individualPaths } from '@nodifi/paths/shared/individuals.paths';
import { organisations as organisationPaths } from '@nodifi/paths/shared/organisations.paths';
import { FieldWrapper } from '@nodifi/ui/src/components';
import { Control, FieldErrors, useWatch } from 'react-hook-form';
import { CreateDealSchemaType } from '../../../schemas/CreateDeal.schema';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

interface DuplicateRecord {
  id: string;
  name: string;
  text1: string;
  text2: string;
}

interface DuplicateRecordsFoundProps {
  duplicates: DuplicateRecord[];
  type: 'individual' | 'organisation';
  control: Control<CreateDealSchemaType>;
  errors: FieldErrors<CreateDealSchemaType>;
}

export const DuplicateRecordsFound = ({ duplicates, type, control, errors }: DuplicateRecordsFoundProps) => {
  const hasStrictDuplicates = useWatch({ control, name: 'applicant.hasStrictDuplicates' });

  if (duplicates.length === 0) {
    return null;
  }

  const handleRowClick = (id: string) => {
    const url =
      type === 'individual'
        ? individualPaths.individuals.individual.home.href(id)
        : organisationPaths.organisations.organisation.home.href(id);
    window.open(url, '_blank');
  };

  return (
    <Stack spacing={1}>
      <Typography variant="h4" color="warning.main">
        Duplicate Records Found
      </Typography>
      <Typography color="text.secondary">
        Existing {type === 'individual' ? 'individuals' : 'organisations'} have been found which match the name or
        contact details, please check the results prior to creating the record.
      </Typography>
      <TableContainer sx={{ flex: 1, maxHeight: { xs: '60vh', md: '70vh' } }}>
        <Table>
          <TableBody>
            {duplicates.map((record, index) => (
              <StyledTableRow
                onClick={() => handleRowClick(record.id)}
                noHover
                key={record.id}
                noBorderBottom={duplicates.length === index + 1}
                sx={{ cursor: 'pointer' }}
              >
                <TableCell>
                  <Typography noWrap variant="body2">
                    {record.name || '-'}
                  </Typography>
                </TableCell>
                <TableCell sx={{ maxWidth: 250 }}>
                  <Typography variant="small" noWrap>
                    {record.text1 || '-'}
                  </Typography>
                </TableCell>
                <TableCell sx={{ maxWidth: 120 }}>
                  <Typography variant="small" noWrap>
                    {record.text2 || '-'}
                  </Typography>
                </TableCell>
                <TableCell width={10}>
                  <OpenInNewOutlined color="info" fontSize="small" />
                </TableCell>
              </StyledTableRow>
            ))}
          </TableBody>
        </Table>
      </TableContainer>
      {hasStrictDuplicates ? (
        <Alert severity="warning">
          <Typography variant="body2">Organisations with the same ABN or ACN are not allowed.</Typography>
        </Alert>
      ) : (
        <FieldWrapper
          fieldId={'applicant.duplicatesChecked'}
          error={!!errors.applicant?.duplicatesChecked}
          errorMessage={errors.applicant?.duplicatesChecked?.message}
          renderField={() => (
            <FormControlLabel
              label="Duplicates checked"
              control={<CheckboxField control={control} name="applicant.duplicatesChecked" />}
            />
          )}
        />
      )}
    </Stack>
  );
};
