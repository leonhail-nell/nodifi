import OpenInNewOutlined from '@mui/icons-material/OpenInNewOutlined';
import {
  FormControlLabel,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TextField,
  Typography,
} from '@mui/material';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { useFormContext } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import { StyledTableRow } from '..';
import { CreateIndividualSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { CheckboxField } from '../Forms/CheckboxField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedPhoneField } from '../Forms/MaskedPhoneField.component';

interface CreateIndividualFormProps {
  duplicates?: App.Crm.Individuals.Data.Responses.DuplicateData[];
}

export const CreateIndividualForm = ({ duplicates = [] }: CreateIndividualFormProps) => {
  const methods = useFormContext<CreateIndividualSchemaType>();
  const navigate = useNavigate();

  const {
    formState: { errors },
    register,
    control,
  } = methods;

  return (
    <Stack spacing={1}>
      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 4 }}>
        <FieldWrapper
          fieldId={'firstName'}
          label={'First Name'}
          error={!!errors?.firstName}
          errorMessage={errors?.firstName?.message}
          labelAdornment={
            <Typography variant="small" fontStyle={'italic'}>
              Required
            </Typography>
          }
          renderField={(error, id) => <TextField id={id} error={error} {...register('firstName')} />}
        />
        <FieldWrapper
          fieldId={'middleName'}
          label={'Middle Name'}
          error={!!errors?.middleName}
          errorMessage={errors?.middleName?.message}
          renderField={(error, id) => <TextField id={id} error={error} {...register('middleName')} />}
        />
        <FieldWrapper
          fieldId={'lastName'}
          label={'Last Name'}
          error={!!errors?.lastName}
          errorMessage={errors?.lastName?.message}
          labelAdornment={
            <Typography variant="small" fontStyle={'italic'}>
              Required
            </Typography>
          }
          renderField={(error, id) => <TextField id={id} error={error} {...register('lastName')} />}
        />
        <FieldWrapper
          fieldId={'preferredName'}
          label={'Preferred Name'}
          renderField={(error, id) => <TextField id={id} error={error} {...register('preferredName')} />}
        />
        <FieldWrapper
          fieldId={'phone'}
          label={'Phone'}
          error={!!errors?.phone}
          errorMessage={errors?.phone?.message}
          renderField={(error) => <MaskedPhoneField id={'phone'} control={control} name={'phone'} error={error} />}
        />
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'email'}
            label={'Email'}
            error={!!errors?.email}
            errorMessage={errors?.email?.message}
            renderField={(error, id) => <TextField id={id} error={error} {...register('email')} />}
          />
        </LayoutGridItem>
      </LayoutGrid>
      {duplicates.length > 0 && (
        <Stack spacing={1}>
          <Typography variant="h4" color="warning">
            Duplicate Records Found
          </Typography>
          <Typography color="text.secondary">
            Existing individuals have been found which match the name or contact details, please check the results prior
            to creating the record.
          </Typography>
          <TableContainer sx={{ flex: 1, maxHeight: { xs: '60vh', md: '70vh' } }}>
            <Table>
              <TableBody>
                {duplicates.map((individual, index) => (
                  <StyledTableRow
                    onClick={() => navigate(paths.individuals.individual.home.href(individual.id))}
                    noHover
                    key={individual.id}
                    noBorderBottom={duplicates.length === index + 1}
                  >
                    <TableCell>
                      <Typography noWrap variant="body2">
                        {individual.name}
                      </Typography>
                    </TableCell>
                    <TableCell sx={{ maxWidth: 250 }}>
                      <Typography variant="small" noWrap>
                        {individual.email}
                      </Typography>
                    </TableCell>
                    <TableCell sx={{ maxWidth: 120 }}>
                      <Typography variant="small" noWrap>
                        {individual.phone}
                      </Typography>
                    </TableCell>
                    <TableCell width={10}>
                      <OpenInNewOutlined color={'info'} fontSize={'small'} />
                    </TableCell>
                  </StyledTableRow>
                ))}
              </TableBody>
            </Table>
          </TableContainer>
          <FormControlLabel
            label={'Duplicates checked'}
            control={<CheckboxField control={control} name={`duplicatesChecked`} />}
          />
        </Stack>
      )}
    </Stack>
  );
};
