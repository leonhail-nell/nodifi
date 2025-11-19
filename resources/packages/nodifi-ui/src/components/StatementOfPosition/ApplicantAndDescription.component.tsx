import { Autocomplete, ListItem, ListItemText, TextField } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsKind } from '@nodifi/types';
import { memo, useCallback, useState } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { Modal } from '../../constants';
import { useModal } from '../../hooks';
import { StatementOfPositionFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PrefillAssetsLiabilitiesDialog } from './PrefillAssetsLiabilitiesDialog.component';

interface ApplicantAndDescriptionProps {
  availableApplicants?: App.Calculators.Data.PartyData[];
}

const ExistingApplicantOption = memo(({ option, ...props }: { option: App.Calculators.Data.PartyData }) => (
  <ListItem {...props} disablePadding>
    <ListItemText primary={option.name} />
  </ListItem>
));

export const ApplicantAndDescription = ({ availableApplicants }: ApplicantAndDescriptionProps) => {
  const {
    control,
    formState: { errors },
    register,
    setValue,
  } = useFormContext<{ input: StatementOfPositionFormSchemaType }>();
  const [open] = useModal(Modal.MergeEntityAssetsLiabilitiesDialog);
  const [selectedParty, setSelectedParty] = useState<App.Calculators.Data.PartyData | undefined>();

  const handlePartySelection = useCallback(
    (selected: App.Calculators.Data.PartyData[], added?: App.Calculators.Data.PartyData) => {
      setValue('input.name', selected.map((party) => party.name).join(', ') ?? '');

      if (added && added.hasAssetsOrLiabilities && added.kind.id === EnumsKind.Person) {
        setSelectedParty(added);
        open();
      }
    },
    [open, setValue]
  );

  return (
    <>
      <LayoutGrid container breakPoints={{ xs: 12 }} columnSpacing={3} rowSpacing={1}>
        {availableApplicants ? (
          <FieldWrapper
            fieldId={'parties'}
            label={'Entity'}
            error={!!errors.input?.parties}
            errorMessage={errors.input?.parties?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'input.parties'}
                render={({ field: { value, onChange, ref, ...field } }) => (
                  <Autocomplete
                    id={'parties'}
                    getOptionLabel={(option) => option.name}
                    isOptionEqualToValue={(option, value) => option.id === value.id}
                    value={
                      availableApplicants?.filter((applicant) =>
                        value.map((party) => party?.id || '').includes(applicant.id)
                      ) ?? []
                    }
                    onChange={(_, selected) => {
                      const addedParty = selected.find((party) => !value.map((p) => p.id).includes(party.id));
                      handlePartySelection(selected, addedParty);
                      onChange(selected);
                    }}
                    getOptionKey={(option) => option.id}
                    renderOption={(props, option) => (
                      <ExistingApplicantOption {...props} key={option.id} option={option} />
                    )}
                    options={availableApplicants}
                    {...field}
                    renderInput={(params) => <TextField {...params} error={error} inputRef={ref} />}
                    groupBy={(option) =>
                      option.kind.id === EnumsKind.Business || option.kind.id === EnumsKind.Person
                        ? t(option.kind.id, { ns: 'commercialFeasibility' })
                        : option.kind.name
                    }
                    multiple
                    selectOnFocus
                    clearOnBlur
                    blurOnSelect
                    limitTags={4}
                  />
                )}
              />
            )}
          />
        ) : (
          <FieldWrapper
            fieldId="name"
            label="Name of Applicant"
            error={!!errors.input?.name}
            errorMessage={errors.input?.name?.message}
            renderField={(error) => <TextField error={error} id={'name'} {...register('input.name')} />}
          />
        )}
        <FieldWrapper
          fieldId="description"
          label="Description"
          error={!!errors.input?.description}
          errorMessage={errors.input?.description?.message}
          renderField={(error) => (
            <TextField error={error} id={'description'} {...register('input.description')} multiline minRows={2} />
          )}
        />
      </LayoutGrid>
      <PrefillAssetsLiabilitiesDialog selectedParty={selectedParty} />
    </>
  );
};
