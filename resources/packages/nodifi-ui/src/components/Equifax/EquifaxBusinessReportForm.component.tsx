import SearchOutlinedIcon from '@mui/icons-material/SearchOutlined';
import { Autocomplete, Button, Divider, Stack, TextField, Typography } from '@mui/material';
import { EquifaxEnumsOrganisationSearchMethod } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import {
  Control,
  Controller,
  UseFormRegister,
  UseFormResetField,
  UseFormSetValue,
  useFormState,
  useWatch,
} from 'react-hook-form';
import { EquifaxReportSelector, FieldWrapper, MaskedField } from '..';
import { EquifaxReportIconMap } from '../../constants';
import { EquifaxBusinessReportSearchSchemaType } from '../../schemas';
import { EquifaxApplyBusinessData, EquifaxSearchTypeOptions } from '../../types';
import { EquifaxOrganisationListItem } from './EquifaxOrganisationListItem.component';

interface EquifaxBusinessReportForm {
  control: Control<EquifaxBusinessReportSearchSchemaType>;
  handleProductSelection: (product: App.Equifax.Data.ProductData) => void;
  handleSearch: () => void;
  onRunReport: (organisation: App.Equifax.OrganisationIdentification.DTO.OrganisationData) => void;
  isSearching: boolean;
  businessData: EquifaxApplyBusinessData;
  productType: App.Equifax.Data.ProductData;
  otherProducts: App.Equifax.Data.ProductData[];
  organisationData?: App.Equifax.OrganisationIdentification.DTO.OrganisationData[];
  register: UseFormRegister<EquifaxBusinessReportSearchSchemaType>;
  setValue: UseFormSetValue<EquifaxBusinessReportSearchSchemaType>;
  resetField: UseFormResetField<EquifaxBusinessReportSearchSchemaType>;
}

export const EquifaxBusinessReportForm = ({
  control,
  handleProductSelection,
  handleSearch,
  onRunReport,
  isSearching,
  productType,
  otherProducts,
  organisationData,
  businessData,
  setValue,
  register,
  resetField,
}: EquifaxBusinessReportForm) => {
  const { errors } = useFormState({ control });
  const typeWatch = useWatch({ control, name: 'searchMethod' });
  const [activeOrganisation, setActiveOrganisation] =
    useState<App.Equifax.OrganisationIdentification.DTO.OrganisationData | null>(null);

  const maskedFormat = useMemo(() => {
    switch (typeWatch) {
      case EquifaxEnumsOrganisationSearchMethod.Abn:
        return '## ### ### ###';
      case EquifaxEnumsOrganisationSearchMethod.Acn:
        return '### ### ###';
      default:
        return '';
    }
  }, [typeWatch]);

  const handleSearchMethodChange = useCallback(
    (value: string) => {
      resetField('searchValue');
      switch (value) {
        case EquifaxEnumsOrganisationSearchMethod.Abn:
          setValue('searchValue', businessData?.abn || '');
          break;
        case EquifaxEnumsOrganisationSearchMethod.Acn:
          setValue('searchValue', businessData?.acn || '');
          break;
        default:
          setValue('searchValue', businessData?.legalEntityName || businessData?.businessName || '');
          break;
      }
    },
    [
      businessData?.abn,
      businessData?.acn,
      businessData?.businessName,
      businessData?.legalEntityName,
      resetField,
      setValue,
    ]
  );

  const handleSelected = useCallback(
    (organisation: App.Equifax.OrganisationIdentification.DTO.OrganisationData) => {
      if (activeOrganisation?.acn === organisation.acn) {
        setActiveOrganisation(null);
        return;
      }

      setActiveOrganisation(organisation);
    },
    [activeOrganisation?.acn]
  );

  const handleRunReport = useCallback(() => {
    if (activeOrganisation) {
      onRunReport(activeOrganisation);
    }
  }, [activeOrganisation, onRunReport]);

  const disableForm = useMemo(() => isSearching, [isSearching]);

  return (
    <Stack width={'100%'} spacing={2}>
      <EquifaxReportSelector
        key={productType.title}
        icon={EquifaxReportIconMap[productType.title]}
        title={productType.title}
        description={productType.description}
        otherProducts={otherProducts}
        onClick={handleProductSelection}
      />

      <Stack
        display={'flex'}
        spacing={2}
        justifyContent={'space-between'}
        alignItems={'center'}
        width={'100%'}
        flexDirection={'row'}
      >
        <FieldWrapper
          sx={{ flex: 1 }}
          fieldId={'searchMethod'}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'searchMethod'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, data) => {
                    onChange(data?.value ?? null);
                    handleSearchMethodChange(data?.value);
                  }}
                  value={EquifaxSearchTypeOptions.find((o) => o.value === value)}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={EquifaxSearchTypeOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  disabled={disableForm}
                  disableClearable
                />
              )}
            />
          )}
        />

        <FieldWrapper
          sx={{ flex: { xs: 2, sm: 3 } }}
          fieldId={'search'}
          error={!!errors?.searchValue}
          errorMessage={errors?.searchValue?.message}
          renderField={(error) =>
            typeWatch === EquifaxEnumsOrganisationSearchMethod.EntityName ? (
              <TextField {...register('searchValue')} error={error} disabled={disableForm} />
            ) : (
              <MaskedField
                control={control}
                name={'searchValue'}
                disabled={disableForm}
                error={error}
                format={maskedFormat}
                allowEmptyFormatting
              />
            )
          }
        />

        <Button
          variant={'light'}
          startIcon={<SearchOutlinedIcon />}
          sx={{ flexBasis: 140, flexShrink: 0, alignSelf: 'flex-start', marginY: 0.5 }}
          onClick={handleSearch}
          loading={isSearching}
          disabled={disableForm}
        >
          Search
        </Button>
      </Stack>

      {organisationData?.length === 0 ? (
        <Typography color={'text.secondary'}>No search results found.</Typography>
      ) : (
        <Stack divider={<Divider />} spacing={1}>
          {organisationData?.map((organisation: App.Equifax.OrganisationIdentification.DTO.OrganisationData) => (
            <EquifaxOrganisationListItem
              key={organisation.acn}
              organisation={organisation}
              onSelect={handleSelected}
              onRunReport={handleRunReport}
              selected={activeOrganisation?.acn === organisation.acn}
            />
          ))}
        </Stack>
      )}
    </Stack>
  );
};
