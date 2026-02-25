import { startStimulusApp } from '@symfony/stimulus-bridge';

// Registra los controladores de Stimulus definidos en controllers.json
// y los que haya en la carpeta controllers/
export const app = startStimulusApp(require.context(
    '@symfony/stimulus-bridge/lazy-controller-loader!./controllers',
    true,
    /\.[jt]sx?$/
));

// Para añadir controladores externos, descomentar y registrar aquí:
// app.register('nombre_controlador', ControladorImportado);
