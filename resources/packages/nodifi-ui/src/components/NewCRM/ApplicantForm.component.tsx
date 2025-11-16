import OpenInNewOutlined from '@mui/icons-material/OpenInNewOutlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import {
  Autocomplete,
  Button,
  Checkbox,
  FormControlLabel,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableRow,
  TextField,
  Typography,
} from '@mui/material';
import { EnumsApplicationsApplicationFormType, TypeOfEnumsApplicationsApplicationFormType } from '@nodifi/types';
import { useMemo } from 'react';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import duplicateData from './duplicateRecordsMockData.json';

type dataType = {
  name: string;
  email: string;
  mobile: string;
};

type duplicateRecordRowProps = {
  data: dataType;
  onEdit: (data: dataType) => void;
};

const DuplicateRecordRow = ({ data, onEdit }: duplicateRecordRowProps) => {
  return (
    <TableRow>
      <TableCell>{data.name}</TableCell>
      <TableCell>{data.email}</TableCell>
      <TableCell>{data.mobile}</TableCell>
      <TableCell width={30}>
        <OpenInNewOutlined fontSize={'small'} color={'info'} onClick={() => onEdit(data)} />
      </TableCell>
    </TableRow>
  );
};

const IndividualContactForm = ({ isNew = true }: { isNew?: boolean }) => {
  return (
    <Stack
      sx={(theme) => ({
        backgroundColor: theme.palette.grey[50],
        padding: theme.spacing(2),
        '.MuiInputBase-root': { backgroundColor: 'white' },
      })}
      spacing={1}
    >
      {isNew ? (
        <Stack spacing={1}>
          <Typography variant={'h4'}>New Contact</Typography>
          <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 4 }}>
            <FieldWrapper
              fieldId={'firstName'}
              label={'First Name'}
              renderField={(error, id) => <TextField id={id} error={error} />}
            />
            <FieldWrapper
              fieldId={'middleName'}
              label={'Middle Name'}
              renderField={(error, id) => <TextField id={id} error={error} />}
            />
            <FieldWrapper
              fieldId={'lastName'}
              label={'Last Name'}
              renderField={(error, id) => <TextField id={id} error={error} />}
            />
            <FieldWrapper
              fieldId={'phone'}
              label={'Phone'}
              renderField={(error, id) => <TextField id={id} error={error} />}
            />
            <LayoutGridItem breakPoints={{ xs: 12, sm: 8 }}>
              <FieldWrapper
                fieldId={'email'}
                label={'Email'}
                renderField={(error, id) => <TextField id={id} error={error} />}
              />
            </LayoutGridItem>
          </LayoutGrid>
        </Stack>
      ) : (
        <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 4 }}>
          <KeyValue keyText={'Phone'} valueText={'0400 123 456'} />
          <LayoutGridItem breakPoints={{ xs: 12, sm: 8 }}>
            <KeyValue keyText={'Email'} valueText={'john@email.com'} />
          </LayoutGridItem>
        </LayoutGrid>
      )}
    </Stack>
  );
};

const BusinessContactForm = ({ isNew = true }: { isNew?: boolean }) => {
  return (
    <Stack
      sx={(theme) => ({
        backgroundColor: theme.palette.grey[50],
        padding: theme.spacing(2),
        '.MuiInputBase-root': { backgroundColor: 'white' },
      })}
      spacing={1}
    >
      {isNew ? (
        <Stack spacing={1}>
          <Typography variant={'h4'}>New Contact</Typography>
          <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 4 }}>
            <FieldWrapper
              fieldId={'entityType'}
              label={'Entity Type'}
              renderField={(error, id) => (
                <Autocomplete
                  id={id}
                  getOptionLabel={(option) => option || ''}
                  value={'John Ultimo (Me)'}
                  options={['John Ultimo (Me)', 'Jane Doe', 'Alice Smith']}
                  renderInput={(params) => <TextField error={error} {...params} />}
                />
              )}
            />
            <FieldWrapper
              fieldId={'trustType'}
              label={'Trust Type'}
              renderField={(error, id) => (
                <Autocomplete
                  id={id}
                  getOptionLabel={(option) => option || ''}
                  value={'John Ultimo (Me)'}
                  options={['John Ultimo (Me)', 'Jane Doe', 'Alice Smith']}
                  renderInput={(params) => <TextField error={error} {...params} />}
                />
              )}
            />
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <Stack direction={'row'} spacing={3} alignItems={'center'}>
                <FieldWrapper
                  fieldId={'abn'}
                  label={'ABN'}
                  renderField={(error, id) => <TextField id={id} error={error} />}
                />

                <Button
                  startIcon={<SearchOutlined fontSize={'small'} />}
                  variant={'light'}
                  sx={{ height: 40, px: 2, py: 1, mt: 1, minWidth: 102 }}
                >
                  Search
                </Button>
              </Stack>
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId={'legalName'}
                label={'Legal Entity Name'}
                renderField={(error, id) => <TextField id={id} error={error} />}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId={'businessName'}
                label={'Business Name'}
                renderField={(error, id) => <TextField id={id} error={error} />}
              />
            </LayoutGridItem>
          </LayoutGrid>
        </Stack>
      ) : (
        <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 4 }}>
          <KeyValue keyText={'Legal Entity Name'} valueText={'Wine Brothers Partnership'} />
          <KeyValue keyText={'ABN'} valueText={'12 345 678 901'} />
          <KeyValue keyText={'ACN'} valueText={'12 345 678 901'} />
        </LayoutGrid>
      )}
    </Stack>
  );
};

export const ApplicantForm = ({ applicantType }: { applicantType?: TypeOfEnumsApplicationsApplicationFormType }) => {
  const isIndividual = useMemo(
    () => applicantType === EnumsApplicationsApplicationFormType.Individual,
    [applicantType]
  );
  const isBusiness = useMemo(() => applicantType === EnumsApplicationsApplicationFormType.Business, [applicantType]);
  const isCommercial = useMemo(
    () => applicantType === EnumsApplicationsApplicationFormType.Commercial,
    [applicantType]
  );

  return (
    <Stack spacing={3}>
      <Stack spacing={1}>
        <Typography variant={'h3'}>Applicant</Typography>
        <Typography>Select or create a contact to associate this application with.</Typography>
      </Stack>

      {isIndividual && (
        <Stack spacing={2}>
          <Autocomplete
            id={'createNew'}
            getOptionLabel={(option) => option || ''}
            value={'Create New'}
            options={['Create New', 'Jane Doe', 'Alice Smith']}
            renderInput={(params) => <TextField {...params} />}
          />
          <IndividualContactForm />
        </Stack>
      )}

      {(isBusiness || isCommercial) && (
        <Stack spacing={2}>
          <Typography variant={'h3'}>Organization</Typography>
          <Autocomplete
            id={'createNew'}
            getOptionLabel={(option) => option || ''}
            value={'Create New'}
            options={['Create New', 'Jane Doe', 'Alice Smith']}
            renderInput={(params) => <TextField {...params} />}
          />
          <BusinessContactForm />
        </Stack>
      )}
      {isBusiness && (
        <Stack spacing={2}>
          <Typography variant={'h3'}>Primary Contact</Typography>
          <Autocomplete
            id={'createNew'}
            getOptionLabel={(option) => option || ''}
            value={'Create New'}
            options={['Create New', 'Jane Doe', 'Alice Smith']}
            renderInput={(params) => <TextField {...params} />}
          />
          <IndividualContactForm />
        </Stack>
      )}
      {isCommercial && (
        <Stack spacing={2}>
          <Typography variant={'h3'}>Individual</Typography>
          <Autocomplete
            id={'createNew'}
            getOptionLabel={(option) => option || ''}
            value={'Create New'}
            options={['Create New', 'Jane Doe', 'Alice Smith']}
            renderInput={(params) => <TextField {...params} />}
          />
          <IndividualContactForm />
        </Stack>
      )}

      {duplicateData.data.length && (
        <Stack spacing={2}>
          <Stack spacing={1}>
            <Typography variant={'h4'} color={'warning'}>
              Duplicate Records
            </Typography>
            <Typography>
              Existing individuals have been found which match the name or contact details, please check the results
              prior to creating the record.
            </Typography>
          </Stack>
          <TableContainer>
            <Table>
              <TableBody>
                {duplicateData.data.map((data, index) => (
                  <DuplicateRecordRow key={index} data={data} onEdit={() => true} />
                ))}
              </TableBody>
            </Table>
          </TableContainer>
          <FormControlLabel
            control={<Checkbox checked={false} size={'small'} />}
            label={<Typography>Duplicates Checked</Typography>}
          />
        </Stack>
      )}
    </Stack>
  );
};
