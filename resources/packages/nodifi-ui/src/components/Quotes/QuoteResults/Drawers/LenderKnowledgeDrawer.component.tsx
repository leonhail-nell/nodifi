import ExpandMoreIcon from '@mui/icons-material/ExpandMore';
import { Accordion, AccordionDetails, AccordionSummary, Box, Stack, Typography } from '@mui/material';
import { marked } from 'marked';
import { BaseDrawerSizes, Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { QuoteFormSchemaType } from '../../../../schemas';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { GroupItem } from '../../../Tables/DataGroup.component';

export interface SaveAsQuoteDrawerProps {
  onSave: (quote: QuoteFormSchemaType) => Promise<void> | void;
}

export const LenderKnowledgeDrawer = ({ selectedLenderKnowledge }: { selectedLenderKnowledge?: GroupItem }) => {
  const [, closeLenderKnowledge, lenderKnowledgeIsOpen] = useModal(Modal.QuoteResultsLenderKnowledge);

  return (
    <BaseDrawer
      title={'Lender Knowledge'}
      open={lenderKnowledgeIsOpen}
      onClose={closeLenderKnowledge}
      size={BaseDrawerSizes.sm}
      secondaryAction={{
        text: 'Close',
        onClick: closeLenderKnowledge,
        buttonProps: {
          variant: 'light',
        },
      }}
    >
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} marginBottom={2}>
        <Box
          component={'img'}
          maxWidth={256}
          height={32}
          src={selectedLenderKnowledge?.logo ?? `${import.meta.env.VITE_S3_URL}/img/no-image.png`}
        />
      </Stack>
      {selectedLenderKnowledge &&
        Object.keys(selectedLenderKnowledge.items).map((key, index) => (
          <Accordion
            key={index}
            disableGutters
            elevation={0}
            sx={{
              borderTop: 'none',
              borderBottom: '0.5px solid',
              borderColor: 'divider',
              '&:before': {
                display: 'none',
              },
            }}
          >
            <AccordionSummary expandIcon={<ExpandMoreIcon />}>
              <Stack spacing={1}>
                <Typography>{key}</Typography>
                <Typography color={'text.secondary'}>{selectedLenderKnowledge.items[key]?.label}</Typography>
              </Stack>
            </AccordionSummary>
            <AccordionDetails>
              <Box
                dangerouslySetInnerHTML={{ __html: marked.parse(selectedLenderKnowledge.items[key]?.summary ?? '') }}
                sx={{ whiteSpace: 'break-spaces' }}
              />
            </AccordionDetails>
          </Accordion>
        ))}
    </BaseDrawer>
  );
};
