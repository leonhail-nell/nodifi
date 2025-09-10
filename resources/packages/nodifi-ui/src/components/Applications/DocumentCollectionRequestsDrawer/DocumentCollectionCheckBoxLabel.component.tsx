import { Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { Motion } from '../../../components';
import { TypeOfDocumentCollectionEntityOptions, TypeOfDocumentCollectionIndividualOptions } from '../../../types';

export interface DocumentCollectionCheckBoxLabelProps {
  option: TypeOfDocumentCollectionEntityOptions | TypeOfDocumentCollectionIndividualOptions;
  showDescription: boolean;
  isBusiness: boolean;
}

export const DocumentCollectionCheckBoxLabel = ({
  option,
  showDescription,
  isBusiness,
}: DocumentCollectionCheckBoxLabelProps) => {
  return (
    <Stack>
      <Typography>{t(`label.${option}`, { ns: 'documentCollection' })}</Typography>
      {showDescription && (
        <Motion type="slideAndFadeIn" animate={true} initial={{ translateY: 5, opacity: 0 }}>
          <Typography variant="small" whiteSpace={'pre-line'}>
            {isBusiness
              ? t(`entity.${option as TypeOfDocumentCollectionEntityOptions}`, {
                  ns: 'documentCollection',
                })
              : t(`individual.${option as TypeOfDocumentCollectionIndividualOptions}`, {
                  ns: 'documentCollection',
                })}
          </Typography>
        </Motion>
      )}
    </Stack>
  );
};
