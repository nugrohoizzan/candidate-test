import * as THREE from 'three';
import { FBXLoader } from 'three/addons/loaders/FBXLoader.js';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { CSS2DRenderer, CSS2DObject } from 'three/addons/renderers/CSS2DRenderer.js';

const scene = new THREE.Scene();

const camera = new THREE.PerspectiveCamera(
    60,
    window.innerWidth / window.innerHeight,
    0.1,
    1000
);

camera.position.set(14, 10, 16);

const renderer = new THREE.WebGLRenderer({ antialias: true });
renderer.setSize(window.innerWidth, window.innerHeight);
document.body.appendChild(renderer.domElement);

const labelRenderer = new CSS2DRenderer();
labelRenderer.setSize(window.innerWidth, window.innerHeight);
labelRenderer.domElement.style.position = 'absolute';
labelRenderer.domElement.style.top = '0px';
labelRenderer.domElement.style.pointerEvents = 'none';
document.body.appendChild(labelRenderer.domElement);

const controls = new OrbitControls(camera, renderer.domElement);

const light = new THREE.DirectionalLight(0xffffff, 1);
light.position.set(10, 20, 10);
scene.add(light);

scene.add(new THREE.AmbientLight(0xffffff, 0.9));

function applyEdges(mesh) {
    mesh.traverse((child) => {
        if (child.isMesh) {
            const edges = new THREE.EdgesGeometry(child.geometry);
            const line = new THREE.LineSegments(
                edges,
                new THREE.LineBasicMaterial({ color: 0xffffff })
            );
            child.add(line);
        }
    });
}

function createLabel(text, x, y, z) {
    const div = document.createElement('div');
    div.style.color = 'white';
    div.style.fontSize = '12px';
    div.style.background = 'rgba(0,0,0,0.6)';
    div.style.padding = '2px';
    div.textContent = text;

    const label = new CSS2DObject(div);
    label.position.set(x, y, z);
    return label;
}

const loader = new FBXLoader();

loader.load(
    new URL('../../model/wood/wood.fbx', import.meta.url).href,
    (object) => {

        const box = new THREE.Box3().setFromObject(object);
        const center = box.getCenter(new THREE.Vector3());
        object.position.sub(center);

        const baseRight = object.clone();
        baseRight.scale.set(7, 0.3, 1.2);
        baseRight.position.set(-1, 0, 0);
        applyEdges(baseRight);

        const baseBack = object.clone();
        baseBack.scale.set(6.5, 0.4, 1.2);
        baseBack.position.set(-0.5, 0, -2);
        applyEdges(baseBack);

        const top = object.clone();
        top.scale.set(6, 0.4, 1);
        top.position.set(0, 0.8, -1);
        applyEdges(top);

        scene.add(baseRight);
        scene.add(baseBack);
        scene.add(top);

        scene.add(createLabel('2m', -5, 0, 0));
        scene.add(createLabel('3m', 4, 0, -4));
        scene.add(createLabel('0.4m', 0, 1, -1));
    },
    undefined,
    (error) => {
        console.error(error);
    }
);

function animate() {
    requestAnimationFrame(animate);
    controls.update();
    renderer.render(scene, camera);
    labelRenderer.render(scene, camera);
}

animate();

window.addEventListener('resize', () => {
    camera.aspect = window.innerWidth / window.innerHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(window.innerWidth, window.innerHeight);
    labelRenderer.setSize(window.innerWidth, window.innerHeight);
});