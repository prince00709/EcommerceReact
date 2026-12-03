import React, { Suspense, useMemo } from 'react';
import { Canvas } from '@react-three/fiber';
import { Float, MeshDistortMaterial, Sparkles } from '@react-three/drei';
import * as THREE from 'three';

function prefersReducedMotion() {
    try {
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    } catch {
        return false;
    }
}

function isMobile() {
    try {
        return window.matchMedia('(max-width: 767px)').matches;
    } catch {
        return false;
    }
}

function SoftOrb({ position, color = '#c9a227', scale = 1, speed = 0.8 }) {
    return (
        <Float speed={speed} rotationIntensity={0.35} floatIntensity={1.2}>
            <mesh position={position} scale={scale}>
                <sphereGeometry args={[1, 48, 48]} />
                <MeshDistortMaterial
                    color={color}
                    roughness={0.28}
                    metalness={0.55}
                    distort={0.28}
                    speed={1.4}
                    transparent
                    opacity={0.72}
                />
            </mesh>
        </Float>
    );
}

function GlassPanel({ position, rotation, size = [2.2, 3.2], color = '#ffffff' }) {
    return (
        <Float speed={0.7} rotationIntensity={0.2} floatIntensity={0.6}>
            <mesh position={position} rotation={rotation}>
                <planeGeometry args={size} />
                <meshPhysicalMaterial
                    color={color}
                    metalness={0.15}
                    roughness={0.18}
                    transmission={0.55}
                    thickness={0.6}
                    transparent
                    opacity={0.35}
                    side={THREE.DoubleSide}
                />
            </mesh>
        </Float>
    );
}

function ProductPlane({ url, config }) {
    const texture = useMemo(() => {
        if (!url || typeof window === 'undefined') return null;
        const loader = new THREE.TextureLoader();
        const tex = loader.load(url);
        tex.colorSpace = THREE.SRGBColorSpace;
        return tex;
    }, [url]);

    const scale = Number(config?.scale) || 1;
    const speed = Number(config?.rotation_speed) || 0.35;

    return (
        <Float speed={1 + speed} rotationIntensity={0.45} floatIntensity={1.1}>
            <group scale={scale}>
                <mesh position={[0, 0.15, 0]} castShadow>
                    <planeGeometry args={[2.1, 2.7]} />
                    <meshStandardMaterial map={texture || undefined} color={texture ? '#ffffff' : '#222'} metalness={0.2} roughness={0.45} />
                </mesh>
                <mesh position={[0, -1.55, 0]} rotation={[-Math.PI / 2, 0, 0]} receiveShadow>
                    <circleGeometry args={[1.35, 48]} />
                    <meshStandardMaterial color="#111114" metalness={0.7} roughness={0.35} transparent opacity={0.55} />
                </mesh>
            </group>
        </Float>
    );
}

function AtmosphereScene({ accent = '#c9a227', mode = 'hero' }) {
    const mobile = isMobile();
    return (
        <>
            <color attach="background" args={['#000000']} />
            <fog attach="fog" args={['#050505', 6, mobile ? 16 : 22]} />
            <ambientLight intensity={0.45} />
            <directionalLight position={[4, 6, 3]} intensity={1.15} color="#fff6e8" />
            <pointLight position={[-4, 1, 2]} intensity={1.4} color={accent} />
            <pointLight position={[3, -2, -2]} intensity={0.7} color="#6ea8ff" />

            <SoftOrb position={[-2.4, 1.1, -1.2]} color={accent} scale={mobile ? 0.7 : 1.05} />
            <SoftOrb position={[2.6, -0.4, -1.8]} color="#8eb6ff" scale={mobile ? 0.55 : 0.85} speed={1.1} />
            {!mobile ? <SoftOrb position={[0.2, 2.1, -3]} color="#ffffff" scale={0.45} speed={0.55} /> : null}

            <GlassPanel position={[-1.5, 0.2, 0.2]} rotation={[0.15, 0.45, -0.08]} />
            {!mobile ? <GlassPanel position={[1.8, -0.3, -0.4]} rotation={[-0.1, -0.5, 0.12]} size={[1.8, 2.6]} color="#f5efe0" /> : null}

            <Sparkles
                count={mobile ? 28 : mode === 'hero' ? 70 : 42}
                scale={[10, 6, 4]}
                size={2.2}
                speed={0.35}
                opacity={0.55}
                color={accent}
            />
        </>
    );
}

function ProductScene({ imageUrl, config, accent = '#c9a227' }) {
    return (
        <>
            <color attach="background" args={['#070708']} />
            <fog attach="fog" args={['#070708', 5, 14]} />
            <ambientLight intensity={0.55} />
            <directionalLight position={[3, 5, 2]} intensity={1.2} />
            <pointLight position={[-3, 1, 2]} intensity={1.1} color={accent} />
            <ProductPlane url={imageUrl} config={config} />
            <Sparkles count={36} scale={[6, 4, 3]} size={2} speed={0.4} opacity={0.45} color={accent} />
        </>
    );
}

export function CinematicHeroStage({ accent, className = '', config = {} }) {
    if (prefersReducedMotion() || (isMobile() && config.mobile_fallback === 'hide')) return null;
    return (
        <div className={`ch-3d-stage ${className}`.trim()} aria-hidden>
            <Canvas
                dpr={[1, 1.5]}
                camera={{ position: [0, 0, 6.2], fov: 42 }}
                gl={{ antialias: true, alpha: true, powerPreference: 'high-performance' }}
                style={{ background: 'transparent' }}
            >
                <Suspense fallback={null}>
                    <AtmosphereScene accent={accent} mode="hero" />
                </Suspense>
            </Canvas>
        </div>
    );
}

export function CinematicProductStage({ imageUrl, accent, config = {}, className = '' }) {
    if (prefersReducedMotion()) return null;
    if (isMobile() && config.mobile_fallback === 'hide') return null;
    return (
        <div className={`ch-3d-stage is-product ${className}`.trim()} aria-hidden>
            <Canvas dpr={[1, 1.5]} camera={{ position: [0, 0.2, 5.2], fov: 40 }} gl={{ antialias: true, alpha: true }}>
                <Suspense fallback={null}>
                    <ProductScene imageUrl={imageUrl} config={config} accent={accent} />
                </Suspense>
            </Canvas>
        </div>
    );
}

export default function CinematicAtmosphere({ accent = '#c9a227', enabled = true }) {
    if (!enabled || prefersReducedMotion()) return null;
    return (
        <div className="ch-3d-atmosphere" aria-hidden>
            <Canvas dpr={[1, 1.25]} camera={{ position: [0, 0, 8], fov: 45 }} gl={{ antialias: false, alpha: true }}>
                <Suspense fallback={null}>
                    <ambientLight intensity={0.2} />
                    <Sparkles count={isMobile() ? 18 : 40} scale={[14, 10, 4]} size={1.6} speed={0.25} opacity={0.35} color={accent} />
                </Suspense>
            </Canvas>
        </div>
    );
}
