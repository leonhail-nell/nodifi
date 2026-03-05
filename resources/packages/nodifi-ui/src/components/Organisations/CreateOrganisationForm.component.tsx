import OpenInNewOutlined from '@mui/icons-material/OpenInNewOutlined';
import {
  Autocomplete,
  FormControlLabel,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TextField,
  Typography,
} from '@mui/material';
import { organisations as paths } from '@nodifi/paths/shared/organisations.paths';
import { EnumsTrustType, NodifiEnumKindsBusiness } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { Controller, useFormContext, useWatch } from 'react-hook-form';
import { MaskedField, StyledTableRow } from '..';
import { Modal } from '../../constants';
import { useModal } from '../../hooks';
import { CreateOrganizationSchemaType } from '../../schemas';
import { AbnLookupDrawer, AbnLookupDrawerProps } from '../AbnLookup/AbnLookupDrawer.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { AbnField } from '../Forms/AbnField.component';
import { CheckboxField } from '../Forms/CheckboxField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

interface CreateOrganisationFormProps {
  duplicates?: App.Crm.Organisations.Data.Responses.DuplicateData[];
  isDuplicateAbnOrAcn?: boolean;
}

export const CreateOrganisationForm = ({
  duplicates = [],
  isDuplicateAbnOrAcn = false,
}: CreateOrganisationFormProps) => {
  const methods = useFormContext<CreateOrganizationSchemaType>();
  const [openAbnModal, closeAbnModal] = useModal(Modal.SearchAbnDrawer);

  const {
    formState: { errors },
    register,
    control,
    setValue,
    resetField,
  } = methods;

  const [entityTypeValue, abnValue] = useWatch({
    control,
    name: ['entityType', 'abn'],
  });

  const entityTypeOptions = useMemo(
    () =>
      Object.entries(NodifiEnumKindsBusiness)
        .map(([label, value]) => ({ value, label }))
        .filter((option) => option.value !== NodifiEnumKindsBusiness.Business),
    []
  );

  const handleSelectAbn: AbnLookupDrawerProps['onSelected'] = useCallback(
    (selected) => {
      setValue('legalName', selected.legalEntityName ?? '');
      setValue('abn', selected.abn ?? '');
      closeAbnModal();
    },
    [closeAbnModal, setValue]
  );

  return (
    <Stack spacing={1}>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }}>
        <FieldWrapper
          fieldId={'entityType'}
          label={'Entity Type'}
          error={!!errors.entityType}
          errorMessage={errors.entityType?.message}
          labelAdornment={
            <Typography variant="small" fontStyle={'italic'}>
              Required
            </Typography>
          }
          renderField={(error) => (
            <Controller
              control={control}
              name={'entityType'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  onChange={(_, value) => {
                    onChange(value?.value);
                    resetField('acn', { defaultValue: '' });
                  }}
                  value={entityTypeOptions?.find((i) => i.value === value) ?? null}
                  getOptionKey={(option) => option.value}
                  getOptionLabel={(option) => option.label}
                  options={entityTypeOptions}
                  renderInput={(params) => (
                    <TextField {...params} error={error} {...field} inputRef={ref} placeholder={''} />
                  )}
                />
              )}
            />
          )}
        />
        {entityTypeValue === NodifiEnumKindsBusiness.Trust && (
          <FieldWrapper
            fieldId={'trustType'}
            label={'Trust Type'}
            error={!!errors.trustType}
            errorMessage={errors.trustType?.message}
            labelAdornment={
              <Typography variant="small" fontStyle={'italic'}>
                Required
              </Typography>
            }
            renderField={(error) => (
              <Controller
                control={control}
                name={'trustType'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    onChange={(_, value) => onChange(value)}
                    value={value}
                    options={Object.values(EnumsTrustType)}
                    renderInput={(params) => (
                      <TextField {...params} error={error} {...field} inputRef={ref} placeholder={''} />
                    )}
                  />
                )}
              />
            )}
          />
        )}
      </LayoutGrid>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }}>
        <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            fieldId={'abn'}
            label={'ABN'}
            error={!!errors.abn}
            errorMessage={errors.abn?.message}
            renderField={(error, id) => (
              <AbnField
                id={id}
                control={control}
                name={'abn'}
                error={error}
                onSearch={openAbnModal}
                searchButtonLabel={'Search ABR'}
              />
            )}
          />
        </LayoutGridItem>
        {entityTypeValue === NodifiEnumKindsBusiness.Company && (
          <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              fieldId={'acn'}
              label={'ACN'}
              error={!!errors.acn}
              errorMessage={errors.acn?.message}
              renderField={(error, id) => (
                <MaskedField id={id} control={control} name={'acn'} error={error} format={'### ### ###'} />
              )}
            />
          </LayoutGridItem>
        )}
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'legalName'}
            label={'Legal Entity Name'}
            error={!!errors.legalName}
            errorMessage={errors.legalName?.message}
            labelAdornment={
              <Typography variant="small" fontStyle={'italic'}>
                Required
              </Typography>
            }
            renderField={(error, id) => <TextField id={id} error={error} {...register('legalName')} />}
          />
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'businessName'}
            label={'Business Name'}
            renderField={(error, id) => <TextField id={id} error={error} {...register('businessName')} />}
          />
        </LayoutGridItem>
      </LayoutGrid>

      {duplicates.length > 0 && (
        <Stack spacing={1}>
          <Typography variant="h4" color="warning">
            Duplicate Records Found
          </Typography>
          <Typography color="text.secondary">
            Existing entities have been found which match the name, ABN or ACN for this entity, please check the results
            prior to creating the record.
          </Typography>
          <TableContainer sx={{ flex: 1, maxHeight: { xs: '60vh', md: '70vh' } }}>
            <Table>
              <TableBody>
                {duplicates.map((organisation, index) => (
                  <StyledTableRow
                    onClick={() => window.open(paths.organisations.organisation.home.href(organisation.id))}
                    noHover
                    key={organisation.id}
                    noBorderBottom={duplicates.length === index + 1}
                  >
                    <TableCell>
                      <Typography noWrap variant="body2">
                        {organisation.name}
                      </Typography>
                    </TableCell>
                    <TableCell sx={{ maxWidth: 250 }}>
                      {!!organisation.abn && (
                        <Typography variant="small" noWrap>
                          {`ABN: ${organisation.abn}`}
                        </Typography>
                      )}
                    </TableCell>
                    <TableCell sx={{ maxWidth: 120 }}>
                      {!!organisation.acn && (
                        <Typography variant="small" noWrap>
                          {`ACN: ${organisation.acn}`}
                        </Typography>
                      )}
                    </TableCell>
                    <TableCell width={10}>
                      <OpenInNewOutlined color={'info'} fontSize={'small'} />
                    </TableCell>
                  </StyledTableRow>
                ))}
              </TableBody>
            </Table>
          </TableContainer>
          {!isDuplicateAbnOrAcn && (
            <FormControlLabel
              label={'Duplicates checked'}
              control={<CheckboxField control={control} name={`duplicatesChecked`} />}
            />
          )}
        </Stack>
      )}
      <AbnLookupDrawer onSelected={handleSelectAbn} value={abnValue} />
    </Stack>
  );
};
